// import { initializeApp } from "https://www.gstatic.com/firebasejs/9.1.3/firebase-app.js";
// import { getAnalytics } from "https://www.gstatic.com/firebasejs/9.1.3/firebase-analytics.js";
// import { getMessaging, getToken } from "https://www.gstatic.com/firebasejs/9.1.3/firebase-messaging.js";

importScripts('https://www.gstatic.com/firebasejs/11.6.1/firebase-app-compat.js');
importScripts('https://www.gstatic.com/firebasejs/11.6.1/firebase-messaging-compat.js');

// TODO: Add SDKs for Firebase products that you want to use
// https://firebase.google.com/docs/web/setup#available-libraries

// Your web app's Firebase configuration
// For Firebase JS SDK v7.20.0 and later, measurementId is optional
const firebaseConfig = {
  apiKey: "AIzaSyBUOeOLYT_nbKCfj7yPJA23689_lkTkRGI",
  authDomain: "gsrm-44069.firebaseapp.com",
  databaseURL: "https://gsrm-44069-default-rtdb.firebaseio.com",
  projectId: "gsrm-44069",
  storageBucket: "gsrm-44069.firebasestorage.app",
  messagingSenderId: "773569883624",
  appId: "1:773569883624:web:9450d280d2f7185b21085d",
  measurementId: "G-9SFBEQ9XC4"
};


firebase.initializeApp(firebaseConfig);

// Retrieve firebase messaging
const messaging = firebase.messaging();

messaging.onBackgroundMessage(function(payload) {
  console.log('Received background message ', payload);

  const notificationTitle = payload.data.title;
  const notificationOptions = {
    body: payload.data.body,
    data: { url: payload.data.link },
    vibrate: [200, 100, 200],

  };
  // self.registration.hideNotification();
  self.registration.showNotification(notificationTitle, notificationOptions);
});

self.addEventListener('notificationclick', function(event) {
  event.notification.close();
  event.waitUntil(
      clients.openWindow(event.notification.data.url)
  );
});