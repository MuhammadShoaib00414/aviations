<x-fullscreen-layout>


<div class="container">
    <h3>Flight Chat - Flight ID: {{ $flightId }}</h3>

    <div id="chat-box" style="border: 1px solid #ccc; height: 400px; overflow-y: scroll; padding: 10px; margin-bottom: 20px;">
        <!-- Messages will show here -->
    </div>

    <form id="chat-form">
        <div class="mb-3">
            <textarea id="message" class="form-control" placeholder="Type your message..."></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Send</button>
    </form>
</div>


@push('scripts')
<!-- Firebase SDK -->
<script type="module">
  // 🔥 Firebase config from your project
  import { initializeApp } from "https://www.gstatic.com/firebasejs/10.12.2/firebase-app.js";
  import { getFirestore, collection, addDoc, query, orderBy, onSnapshot } from "https://www.gstatic.com/firebasejs/10.12.2/firebase-firestore.js";

  const firebaseConfig = {
                apiKey: "AIzaSyBUOeOLYT_nbKCfj7yPJA23689_lkTkRGI",
                authDomain: "gsrm-44069.firebaseapp.com",
                projectId: "gsrm-44069",
                storageBucket: "gsrm-44069.firebasestorage.app",
                messagingSenderId: "773569883624",
                appId: "1:773569883624:web:9450d280d2f7185b21085d"
            };

  const app = initializeApp(firebaseConfig);
  const db = getFirestore(app);

  const flightId = "{{ $flightId }}";
  const userId = "{{ auth()->id() }}";
  const userName = "{{ auth()->user()->name }}";

  const chatBox = document.getElementById('chat-box');
  const form = document.getElementById('chat-form');
  const messageInput = document.getElementById('message');

  const chatRef = collection(db, 'chats', flightId, 'messages');
  const q = query(chatRef, orderBy('created_at'));

  // 👁 Real-time listener
  onSnapshot(q, (snapshot) => {
      chatBox.innerHTML = '';
      snapshot.forEach(doc => {
          const msg = doc.data();
          chatBox.innerHTML += `<p><strong>${msg.sender_name}:</strong> ${msg.message}</p>`;
      });
      chatBox.scrollTop = chatBox.scrollHeight;
  });

  // 🚀 Send message
  form.addEventListener('submit', async (e) => {
      e.preventDefault();
      const message = messageInput.value.trim();
      if (message === '') return;

      await addDoc(chatRef, {
          message: message,
          sender_id: userId,
          sender_name: userName,
          created_at: new Date()
      });

      messageInput.value = '';
  });
</script>
@endpush
</x-fullscreen-layout>