const { app, BrowserWindow, shell, ipcMain, dialog, Tray, Menu, nativeImage } = require('electron')
const { spawn } = require('child_process')
const path = require('path')
const http = require('http')
const fs   = require('fs')

// ── Config ────────────────────────────────────────────────────────────────
const PORT    = 8765
const APP_URL = `http://127.0.0.1:${PORT}`

let mainWindow = null
let tray       = null
let phpProcess = null

// ── Path helpers ──────────────────────────────────────────────────────────
const isPackaged = app.isPackaged

function res(...parts) {
  const base = isPackaged ? process.resourcesPath : path.join(__dirname, '..')
  return path.join(base, ...parts)
}

function phpBin() {
  // Cari PHP di PATH system atau fallback ke XAMPP
  const { execSync } = require('child_process')
  
  // Try: php dari PATH
  try {
    const phpPath = execSync('where php', { encoding: 'utf8' }).split('\n')[0].trim()
    if (phpPath && fs.existsSync(phpPath)) {
      return phpPath
    }
  } catch (e) {
    // PHP tidak di PATH
  }
  
  // Fallback: XAMPP
  const xamppPhp = 'C:\\xampp\\php\\php.exe'
  if (fs.existsSync(xamppPhp)) {
    return xamppPhp
  }
  
  // Fallback: Laragon
  const laragonPhp = 'C:\\laragon\\bin\\php\\php-8.3.14-Win32-vs16-x64\\php.exe'
  if (fs.existsSync(laragonPhp)) {
    return laragonPhp
  }
  
  // Last resort: prompt user
  throw new Error('PHP tidak ditemukan. Install XAMPP atau tambahkan PHP ke PATH.')
}

function artisanDir() {
  return res('app')
}

// ── PHP Server ────────────────────────────────────────────────────────────
function startPhpServer() {
  return new Promise((resolve, reject) => {
    const php    = phpBin()
    const appDir = artisanDir()

    if (!fs.existsSync(php)) {
      return reject(new Error(`PHP tidak ditemukan: ${php}`))
    }
    if (!fs.existsSync(path.join(appDir, 'artisan'))) {
      return reject(new Error(`artisan tidak ditemukan di: ${appDir}`))
    }

    phpProcess = spawn(php, [
      'artisan', 'serve',
      `--host=127.0.0.1`,
      `--port=${PORT}`
    ], {
      cwd: appDir,
      env: { ...process.env, APP_ENV: 'production', APP_DEBUG: 'false' },
      windowsHide: true,
    })

    phpProcess.stdout?.on('data', d => console.log('[PHP]', d.toString().trim()))
    phpProcess.stderr?.on('data', d => console.log('[PHP]', d.toString().trim()))
    phpProcess.on('error', reject)

    // Poll sampai ready
    let tries = 0
    const timer = setInterval(() => {
      tries++
      http.get(APP_URL, () => {
        clearInterval(timer)
        resolve()
      }).on('error', () => {
        if (tries >= 40) {
          clearInterval(timer)
          reject(new Error(`Server tidak merespons setelah 20 detik (port ${PORT})`))
        }
      })
    }, 500)
  })
}

// ── Splash window ─────────────────────────────────────────────────────────
function createSplash() {
  const w = new BrowserWindow({
    width: 420, height: 280,
    frame: false, alwaysOnTop: true,
    backgroundColor: '#0B3D39', resizable: false,
    icon: path.join(__dirname, '..', 'assets', 'icon.png'),
    webPreferences: { nodeIntegration: false }
  })
  w.loadFile(path.join(__dirname, 'splash.html'))
  return w
}

// ── Main window ───────────────────────────────────────────────────────────
function createWindow() {
  mainWindow = new BrowserWindow({
    width: 1400, height: 860,
    minWidth: 1024, minHeight: 640,
    title: 'RC3ID IT Work Hub',
    backgroundColor: '#F6F8FA',
    icon: path.join(__dirname, '..', 'assets', 'icon.png'),
    webPreferences: {
      preload: path.join(__dirname, 'preload.js'),
      nodeIntegration: false,
      contextIsolation: true,
    },
    show: false,
  })

  // Link eksternal → buka di browser sistem
  mainWindow.webContents.setWindowOpenHandler(({ url }) => {
    if (!url.startsWith('http://127.0.0.1')) {
      shell.openExternal(url)
      return { action: 'deny' }
    }
    return { action: 'allow' }
  })

  mainWindow.once('ready-to-show', () => mainWindow.show())
  mainWindow.on('closed', () => { mainWindow = null })

  mainWindow.loadURL(`${APP_URL}/dashboard`)
}

// ── Tray ──────────────────────────────────────────────────────────────────
function createTray() {
  const iconPath = path.join(__dirname, '..', 'assets', 'icon.png')
  if (!fs.existsSync(iconPath)) return

  const icon = nativeImage.createFromPath(iconPath).resize({ width: 16, height: 16 })
  tray = new Tray(icon)
  tray.setToolTip('RC3ID IT Work Hub')
  tray.setContextMenu(Menu.buildFromTemplate([
    { label: 'Buka RC3ID IT Work Hub', click: () => mainWindow ? mainWindow.show() : createWindow() },
    { type: 'separator' },
    { label: 'Keluar', click: () => { app.isQuitting = true; app.quit() } }
  ]))
  tray.on('click', () => mainWindow?.show())
}

// ── Lifecycle ─────────────────────────────────────────────────────────────
app.whenReady().then(async () => {
  const splash = createSplash()
  createTray()

  try {
    await startPhpServer()
    splash.close()
    createWindow()
  } catch (err) {
    splash.close()
    dialog.showErrorBox('Gagal memulai RC3ID IT Work Hub', err.message)
    app.quit()
  }
})

app.on('window-all-closed', () => {
  // Tetap jalan di tray (Windows)
})

app.on('before-quit', () => {
  app.isQuitting = true
  phpProcess?.kill('SIGTERM')
})

app.on('activate', () => {
  if (!mainWindow) createWindow()
})

// ── IPC ───────────────────────────────────────────────────────────────────
ipcMain.handle('app-version',   () => app.getVersion())
ipcMain.handle('open-external', (_, url) => shell.openExternal(url))
