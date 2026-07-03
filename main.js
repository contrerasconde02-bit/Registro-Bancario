const { app, BrowserWindow } = require('electron');

let mainWindow;

app.on('ready', () => {
    mainWindow = new BrowserWindow({
        width: 1000,
        height: 700
    });

    // Carga tu archivo local de XAMPP directamente
    mainWindow.loadURL('http://localhost/Registro Bancario/registro_cliente.php');
});