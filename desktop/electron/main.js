const { app, BrowserWindow, shell, ipcMain, dialog, Tray, Menu, nativeImage } = require('electron')
const { spawn, execSync } = require('child_process')
const path = require('path')
const http = require('http')
const fs = require('fs')

// ── Config ────────────────────────────────────────
const PORT = 8765  // port internal, tidak konflik dengan XAMPP
const APP_URL = `http://127.0.0.1:${PORT}`

let mainWindow = null
let tray = null
let phpProcess = null
let serverReady = false

// ── Resolve paths ─────────────────────────────────
function getResourcePath (...parts) {
  // Saat development: __dirname/../
  // Saat production (bundled): process.resourcesPath
  const base = app.isPackaged
    ? process.resourcesPath
    : path.join(__dirname, '..')
  return path.join(base, ...parts)
}

function getPhpBin () {
  if (app.isPackaged) {
    return getResourcePath('php', 'php.exe')
  }
  // Development: pakai PHP dari XAMPP
  return 'C:\\xampp\\php\\php.exe'
}

function getArtisan () {
  return getResourcePath('app', 'artisan')
}

function getAppDir () {
  return getResourcePath('app')
}

// ── Start PHP artisan serve ───────────────────────
function startPhpServer () {
  return new Promise((resolve, reject) => {
    const php = getPhpBin()
    const artisan = getArtisan()
    const appDir = getAppDir()

    console.log(`[PHP] Starting: ${php} artisan serve --port=${PORT}`)
    console.log(`[PHP] App dir : ${appDir}`)

    if (!fs.existsSync(php)) {
      return reject(new Error(`PHP binary tidak ditemukan: ${php}`))
    }
    if (!fs.existsSync(artisan)) {
      return reject(new Error(`artisan tidak ditemukan: ${artisan}`))
    }

    phpProcess = spawn(php, ['artisan', 'serve', `--port=${PORT}`, '--host=127.0.0.1'], {
      cwd: appDir,
      env: {
        ...process.env,
        APP_ENV: 'production',
        APP_DEBUG: 'false',
      },
      windowsHide: true,
    })

    phpProcess.stdout.on('data', d => console.log('[PHP]', d.toString().trim()))
    phpProcess.stderr.on('data', d => console.log('[PHP ERR]', d.toString().trim()))
    phpProcess.on('error', err => console.error('[PHP] spawn error:', err))

    // Poll sampai server merespons
    let attempts = 0
    const maxAttempts = 40
    const interval = setInterval(() => {
      attempts++
      http.get(APP_URL, (res) => {
        clearInterval(interval)
        serverReady = true
        console.log(`[PHP] Server ready after ${attempts} attempts`)
        resolve()
      }).on('error', () => {
        if (attempts >= maxAttempts) {
          clearInterval(interval)
          reject(new Error('PHP server gagal start setelah 20 detik'))
        }
      })
    }, 500)
  })
}

// ── Create window ─────────────────────────────────
function createWindow () {
  mainWindow = new BrowserWindow({
    width: 1400,
    height: 860,
    minWidth: 1024,
    minHeight: 640,
    title: 'RC3ID IT Work Hub',
    backgroundColor: '#F6F8FA',
    icon: path.join(__dirname, '..', 'assets', 'icon.png'),
    webPreferences: {
      preload: path.join(__dirname, 'preload.js'),
      nodeIntegration: false,
      contextIsolation: true,
      webSecurity: true,
    },
    show: false,
    titleBarStyle: 'default',
  })

  // Buka link eksternal di browser sistem, bukan Electron
  mainWindow.webContents.setWindowOpenHandler(({ url }) => {
    if (!url.startsWith('http://127.0.0.1')) {
      shell.openExternal(url)
      return { action: 'deny' }
    }
    return { action: 'allow' }
  })

  mainWindow.once('ready-to-show', () => mainWindow.show())
  mainWindow.on('closed', () => { mainWindow = null })

  mainWindow.loadURL(APP_URL + '/dashboard')
}

// ── Splash / loading window ───────────────────────
function createSplash () {
  const splash = new BrowserWindow({
    width: 420,
    height: 300,
    frame: false,
    alwaysOnTop: true,
    transparent: false,
    backgroundColor: '#0B3D39',
    resizable: false,
    icon: path.join(__dirname, '..', 'assets', 'icon.png'),
  })
  splash.loadFile(path.join(__dirname, 'splash.html'))
  return splash
}

// ── Tray icon ─────────────────────────────────────
function createTray () {
  const iconPath = path.join(__dirname, '..', 'assets', 'icon.png')
  const icon = nativeImage.createFromPath(iconPath).resize({ width: 16, height: 16 })
  tray = new Tray(icon)

  const menu = Menu.buildFromTemplate([
    { label: 'Buka RC3ID IT Work Hub', click: () => mainWindow ? mainWindow.show() : createWindow() },
    { type: 'separator' },
    { label: 'Keluar', click: () => { app.isQuitting = true; app.quit() } },
  ])

  tray.setToolTip('RC3ID IT Work Hub')
  tray.setContextMenu(menu)
  tray.on('click', () => mainWindow ? mainWindow.show() : null)
}

// ── App lifecycle ─────────────────────────────────
app.whenReady().then(async () => {
  const splash = createSplash()
  createTray()

  try {
    await startPhpServer()
    splash.close()
    createWindow()
  } catch (err) {
    splash.close()
    dialog.showErrorBox('Gagal memulai server', err.message + '\n\nPastikan PHP tersedia dan port ' + PORT + ' tidak dipakai.')
    app.quit()
  }
})

app.on('window-all-closed', () => {
  // Tetap jalan di tray (Windows/Linux)
  if (process.platform !== 'darwin') {
    // Jangan quit, hanya sembunyikan
  }
})

app.on('activate', () => {
  if (BrowserWindow.getAllWindows().length === 0) createWindow()
})

app.on('before-quit', () => {
  app.isQuitting = true
  if (phpProcess) {
    console.log('[PHP] Stopping server...')
    phpProcess.kill('SIGTERM')
  }
})

// ── IPC handlers ─────────────────────────────────
ipcMain.handle('get-app-version', () => app.getVersion())
ipcMain.handle('get-app-path', () => app.getPath('userData'))
ipcMain.handle('open-external', (_, url) => shell.openExternal(url))
