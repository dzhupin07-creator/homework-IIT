// Скрипт: показывает текущее время в боковой панели
function tick() {
  var el = document.getElementById('clock');
  if (el) el.textContent = 'Время: ' + new Date().toLocaleTimeString('ru-RU');
}
tick();
setInterval(tick, 1000);
