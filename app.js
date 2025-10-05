function mostrarPopup() {
    let popup = document.createElement('div');
    popup.style.position = 'fixed';
    popup.style.top = '0';
    popup.style.left = '0';
    popup.style.width = '100%';
    popup.style.height = '100%';
    popup.style.backgroundColor = 'rgba(0,0,0,0.5)';
    popup.style.display = 'flex';
    popup.style.justifyContent = 'center';
    popup.style.alignItems = 'center';
    popup.style.zIndex = '1000';

    popup.innerHTML = `
        <div style="background:#fff; padding:20px; text-align:center; border-radius:10px;">
            <h2>¡Registro exitoso!</h2>
            <button onclick="cerrarPopup()">Regresar al formulario</button>
        </div>
    `;

    document.body.appendChild(popup);
}

function cerrarPopup() {
    let popup = document.querySelector('body > div:last-child');
    if(popup){
        popup.remove();
    }
}