  // Mostrar/ocultar contraseña
  document.getElementById('togglePwd').addEventListener('click', (e)=>{
    const i = document.getElementById('password');
    i.type = i.type === 'password' ? 'text':'password';
  });