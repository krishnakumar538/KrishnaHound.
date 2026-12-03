(() => {
  'use strict';
  const $ = (id) => document.getElementById(id);
  const ua = navigator.userAgent || 'Unavailable';
  const platform = navigator.userAgentData?.platform || navigator.platform || 'Unavailable';
  const timezone = Intl.DateTimeFormat().resolvedOptions().timeZone || 'Unavailable';
  const browserName = /Firefox/i.test(ua) ? 'Firefox' : /Edg/i.test(ua) ? 'Edge' : /Chrome/i.test(ua) ? 'Chrome' : /Safari/i.test(ua) ? 'Safari' : 'Other';

  $('browserCard').textContent = browserName;
  $('platformCard').textContent = platform;
  $('timezoneCard').textContent = timezone;
  $('userAgent').textContent = ua;
  $('platformInfo').textContent = platform;
  $('screenInfo').textContent = `${screen.width} × ${screen.height}`;
  $('languageInfo').textContent = navigator.language || 'Unavailable';
  $('timezoneInfo').textContent = timezone;
  $('cookiesInfo').textContent = navigator.cookieEnabled ? 'Enabled in browser' : 'Disabled in browser';

  function updateClock() {
    $('currentTime').textContent = new Date().toLocaleString();
  }
  updateClock();
  setInterval(updateClock, 1000);

  function addLog(message) {
    const li = document.createElement('li');
    const dot = document.createElement('span');
    dot.className = 'activity-dot';
    const text = document.createElement('span');
    text.textContent = message;
    const time = document.createElement('time');
    time.textContent = new Date().toLocaleTimeString();
    li.append(dot, text, time);
    $('activityList').prepend(li);
  }

  $('locationButton').addEventListener('click', () => {
    const output = $('locationResult');
    if (!('geolocation' in navigator)) {
      output.textContent = 'Geolocation is not supported by this browser.';
      addLog('Location demonstration unavailable.');
      return;
    }
    output.textContent = 'Waiting for your browser permission…';
    navigator.geolocation.getCurrentPosition(
      (position) => {
        const { latitude, longitude, accuracy } = position.coords;
        output.textContent = `Latitude: ${latitude.toFixed(5)} · Longitude: ${longitude.toFixed(5)} · Accuracy: about ${Math.round(accuracy)} m. These values remain in this page only.`;
        addLog('Location displayed locally after permission.');
      },
      (error) => {
        const messages = {
          1: 'Permission was denied. No location was accessed.',
          2: 'Your location is currently unavailable.',
          3: 'The location request timed out.'
        };
        output.textContent = messages[error.code] || 'Unable to get location.';
        addLog('Location request ended without coordinates.');
      },
      { enableHighAccuracy: false, timeout: 12000, maximumAge: 60000 }
    );
  });

  $('clearLog').addEventListener('click', () => {
    $('activityList').replaceChildren();
    addLog('Activity log cleared locally.');
  });

  $('menuButton').addEventListener('click', () => $('sidebar').classList.toggle('open'));
  document.querySelectorAll('.nav-link').forEach(link => {
    link.addEventListener('click', () => {
      document.querySelectorAll('.nav-link').forEach(item => item.classList.remove('active'));
      link.classList.add('active');
      if (window.innerWidth <= 700) $('sidebar').classList.remove('open');
    });
  });
})();
