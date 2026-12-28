const { contextBridge, ipcRenderer } = require('electron')

contextBridge.exposeInMainWorld('rcApp', {
  getVersion:   () => ipcRenderer.invoke('get-app-version'),
  getAppPath:   () => ipcRenderer.invoke('get-app-path'),
  openExternal: (url) => ipcRenderer.invoke('open-external', url),
})
