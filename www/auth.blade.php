<!DOCTYPE html>

<html>
<head>
    <meta charset="utf-8">
    <title>Let's Get You Connected! | Opringo</title>

    <!-- mobile responsive meta -->
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
  
    <!-- theme meta -->
    <meta name="theme-name" content="galaxy" />

    <!-- ** Plugins Needed for the Project ** -->
    @include('includes.auth-header')

</head>
<body>
    <!-- START preloader-wrapper -->
    <div class="preloader-wrapper">
        <div class="preloader-inner">
            <div class="spinner-border text-red"></div>
        </div>
    </div>
    <!-- END preloader-wrapper -->
    
    <!-- START main-wrapper -->
    <section class="d-flex">
  
<!-- start of sidenav -->
        @include('includes.auth-sidebar')
<!-- end of sidenav -->
    <div class="main-content">
        <!-- start of mobile-nav -->
        @include('includes.auth-nav')
        <!-- end of mobile-nav -->

        @yield('contents')

        <!-- start of footer -->
        @if(isset($no_footer) && $no_footer)
            
        @else
        @include('includes.auth-footer')
        @endif
        @if(Auth::check())
        <nav class="mobile-nav navbar navbar-light bg-light d-md-none" id="bottomNavigation">
            <div class=" d-flex justify-content-around">
        
                <a href="{{ route('flirt') }}" class="nav-link @if(isset($members)) active @endif">
                    <i class="fas fa-home"></i>
                </a>
        
                <a href="{{ route('adult') }}" class="nav-link @if(isset($spotlight)) active @endif">
                    <i class="fa fa-diamond"></i>
                </a>
                
                <a href="javascript:void" onclick="@if(Auth::check()) createVideoStory() @else location.href='{{ route('login') }}'; @endif" class="nav-link">
                    <i class="fas fa-plus"></i>
                </a>
        
                <a href="{{ route('hot') }}"
                   class="nav-link @if(isset($hot)) active @endif"
                   onclick="handleHotClick(event, this)">
                    <i class="fas fa-fire"></i>
                </a>
                <!--<a href="#"-->
                <!--   class="nav-link @if(isset($hot)) active @endif"-->
                <!--   onclick="">-->
                <!--    <i class="fas fa-fire"></i>-->
                <!--</a>-->
                
                <a href="{{ route('profile') }}" class="nav-link @if(isset($profile)) active @endif">
                    <i class="fas fa-user"></i>
                </a>
        
            </div>
        </nav>
        @endif

    </div>
    
    </section>
    <!-- END main-wrapper -->

    <!-- All JS Files -->
    @include('includes.auth-modals')
    
    <script>
    if ('serviceWorker' in navigator) {
        window.addEventListener('load', () => {
            navigator.serviceWorker.register('/sw.js')
                .then(registration => {
                    console.log('Opringo Service Worker registered');
                })
                .catch(error => {
                    console.error('Service Worker registration failed:', error);
                });
        });
    }
    </script>
    
    @include('includes.auth-scripts')
    <!-- Floating button -->

    @if(Auth::check())
        <div class="chat-btn" id="chatToggle">
        💬
      </div>
      <!-- Chat box -->
      <div class="chat-box" id="chatBox">
        <div class="chat-header">
          <span>Chat with us</span>
          <button type="button" class="close text-white" id="chatClose">&times;</button>
        </div>
        <div class="chat-body" id="chatBody">
          <div class="text-muted small"> Hello! How can we help you?</div>
        </div>
        <div class="chat-footer">
          <input type="text" id="chatInput" placeholder="Type a message...">
          <button type="button" onclick="sendMessage()">Send</button>
        </div>
      </div>
      
      <!-- Firebase SDK -->
      <!--<script src="https://www.gstatic.com/firebasejs/8.10.1/firebase-app.js"></script>-->
      <script src="https://www.gstatic.com/firebasejs/8.10.1/firebase-database.js"></script>
    
      <script>  
        // ==============================
        // ðŸ”¥ Initialize Firebase
        // ==============================
        // firebaseConfig = {
        //     apiKey: "AIzaSyB-0QbAVc70S8tlVCNFjE19WgYs2Ouwauk",
        //     authDomain: "moremi-210db.firebaseapp.com",
        //     projectId: "sendbird-44548",
        //     databaseURL: "https://sendbird-44548-default-rtdb.firebaseio.com/",
        //     storageBucket: "sendbird-44548.firebasestorage.app",
        //     messagingSenderId: "828076657750",
        //     appId: "1:828076657750:android:84756deef28288ce65bff7",
        //     measurementId: "G-C4H4WC6GZ3"
        // };
        const db = firebase.database();
    
        const userId = '{{ Auth::user()->id }}';
        const userStatusRef = db.ref('/status/' + userId);
        const connectedRef = db.ref('.info/connected');
        
        connectedRef.on('value', snapshot => {
          if (snapshot.val() === false) return;
          userStatusRef.onDisconnect().set({ online: false, lastSeen: new Date().toISOString() });
          userStatusRef.set({ online: true, lastSeen: new Date().toISOString() });
        });

        // ==============================
        // ðŸ’¬ Chat widget logic
        // ==============================
        const chatBox = $('#chatBox');
        const chatBody = $('#chatBody');
        const chatInput = $('#chatInput');
    
        // Toggle open/close
        // $('#chatToggle').on('click', () => chatBox.toggleClass('show'));
        // $('#chatClose').on('click', () => chatBox.removeClass('show'));
    
        // Load messages from localStorage
        let localMessages = JSON.parse(localStorage.getItem('chatMessages')) || [];
        // localMessages.forEach(addMessageToUI);
    
        // Listen for new messages from Firebase
        db.ref('chat')  // 👈 query must start from a reference
        .orderByChild('channel')
        .equalTo('{{ Auth::user()->id.'-admin' }}')
        .on('child_added', snapshot => {
          const msg = snapshot.val();
          addMessageToUI(msg);
          // saveMessageLocally(msg);
        });
    
        // Send message
        $('#sendBtn').on('click', sendMessage);
        chatInput.on('keypress', e => {
          if (e.which === 13) sendMessage();
        });
    
        // const chatInput = $('#chatInput'); // your input selector
        const chateeId = 'admin'; // or extract dynamically
        
        function sendMessage() {
          const text = chatInput.val().trim();
          if (!text) return;
        
          const msg = {
            text,
            channel: '{{ Auth::user()->id }}-admin',
            sender: '{{ Auth::user()->id }}',
            name: '{{ Auth::user()->username }}',
            timestamp: new Date().toISOString()
          };
        
          // Check if chatee is online
          db.ref('/status/' + chateeId).once('value')
            .then(snap => {
              const status = snap.val();
        
              if (status && status.online) {
                // ✅ Chatee online — send via Firebase
                db.ref('chat').push(msg);
              } else {
                  db.ref('chat').push(msg);
                // ❌ Chatee offline — trigger backend notification API
                console.warn('Chatee offline — sending via API');
                triggerOfflineNotification(msg);
              }
        
              chatInput.val('');
            })
            .catch(err => console.error('Error checking status:', err));
        }
        
        function triggerOfflineNotification(msg) {
          fetch('{{ route('notify.live.chat') }}', {
            method: 'POST',
            headers: {
              'Content-Type': 'application/json',
              'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify(msg)
          })
          .then(res => res.json())
          .then(data => console.log('Offline message handled by backend:', data))
          .catch(err => console.error('Error sending offline message:', err));
        }


    
        // Add message to UI
        function addMessageToUI(msg) {
          const isUser = msg.sender === '{{ Auth::user()->id }}';
          const time = new Date(msg.timestamp).toLocaleTimeString([], {hour: '2-digit', minute: '2-digit'});
          const bubble = $(`
            <div class="message ${isUser ? 'sent' : 'received'}">
              ${msg.text}
              <span class="timestamp ${isUser ? 'text-dark' : ''}">${time}</span>
            </div>
          `);
          chatBody.append(bubble);
          chatBody.scrollTop(chatBody[0].scrollHeight);
        }
    
        // Save messages in localStorage
        function saveMessageLocally(msg) {
          localMessages.push(msg);
          if (localMessages.length > 50) localMessages.shift(); // limit history
        //   localStorage.setItem('chatMessages', JSON.stringify(localMessages));
        }
      </script>
      <script>
          @if(isset($room_info))
// load_messages('#chat-box');

// ==============================
// 💬 Chat DOM references
// ==============================
// const db = firebase.database();
$('#imageBtnRoom').on('click', () => {
    $('#imageInputRoom').click();
});
$('#imageInputRoom').on('change', function () {
    const file = this.files[0];
    if (!file) return;

    const channel = '{{ $info['slug'] }}';
    const auth_id = '{{ Auth::user()->id }}';

    const formData = new FormData();
    formData.append('image', file);
    formData.append('channel', channel);
    formData.append('_token', '{{ csrf_token() }}');

    $.ajax({
        url: '{{ url('/chat/upload-image') }}', // Laravel route
        type: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        success: function (res) {

            const msg = { 
                type: 'image',
                imageUrl: res.url,   // returned from server
                channel: channel,
                sender: auth_id,
                name: '{{ Auth::user()->username }}',
                avatar: '{{ Auth::user()->profile_photo_path }}',
                timestamp: new Date().toISOString()
            };

            db.ref('chat').push(msg);
        },
        error: function () {
            alert('Image upload failed');
        }
    });

    this.value = '';
});


const chatBodyRoom = $('#chat-box');           // UL message container
const chatInputRoom = $('#chat-message');       // Input field
const sendBtnRoom = $('.btn-send-room-mesg');         // Send button

let firebaseListener2 = null;

// ==============================
// ⚡ When modal opens → load chat
// ==============================
chatBodyRoom.html('loading...');
startChat();

function startChat() {
    
    // const auth_id = '{{ Auth::user()->id }}';
    // const user_id = localStorage.getItem('chatee_id');

    let channel = '{{ $info['slug'] }}';
    console.log('New channel: '+channel);

    if (!channel) return;

    // Remove old listener
    if (firebaseListener2) firebaseListener2.off();

    firebaseListener2 = db.ref('chat')
        .orderByChild('channel')
        .equalTo(channel);
    chatBodyRoom.html('');
    firebaseListener2.on('child_added', snapshot => {
        const msg = snapshot.val();
        addMessageToUIRoom(msg);
    });
}

// ==============================
// 📤 Send message
// ==============================
sendBtnRoom.on('click', sendMessageRoom);
chatInputRoom.on('keypress', e => {
    if (e.which === 13) sendMessageRoom();
});

function sendMessageRoom() {
    const text = chatInputRoom.val().trim();
    if (!text) return;

    const auth_id = '{{ Auth::user()->id }}';
    const user_id = localStorage.getItem('chatee_id');

    let channel = '{{ $info['slug'] }}';

    const msg = {
        text,
        channel,
        sender: auth_id,
        name: '{{ Auth::user()->username }}',
        avatar: '{{ Auth::user()->profile_photo_path }}',
        timestamp: new Date().toISOString()
    };

    db.ref('chat').push(msg);
    let message = msg;
    chatInputRoom.val('');
     window.emojiEditor.setText('');
    sendUserMessage(user_id, message, auth_id);
}

// ==============================
// 🗨 Render message bubble
// ==============================
function addMessageToUIRoom(msg) {

    const time = new Date(msg.timestamp).toLocaleTimeString([], {
        hour: '2-digit',
        minute: '2-digit'
    });

    let content = '';

    if (msg.type === 'image') {
        content = `
            <img src="${msg.imageUrl}" class="room-chat-image">
        `;
    } else {
        content = `
            <span>${msg.text}</span>
        `;
    }

    const bubble = $(`
        <li class="">
            <div class="d-flex mt-3">
                <a href="/view/user/profile/${msg.name}" target="_blank">
                    <img src= "${msg.avatar.replace("9jaruns", "opringo")}" class="img-sm-avatar">
                </a>
                <div class="ml-2 w-100">
                    
                    <div class="d-flex w-100">
                        <a href="/view/user/profile/${msg.name}" target="_blank">
                            <strong class="text-primary">
                                ${msg.name}
                            </strong>
                        </a>
                        <span class="text-muted float-right" style="margin-left: auto;">
                            ${time}
                        </span>
                    </div>
                    <div class="mt-0">
                        ${content}
                    </div>
                </div>
            </div>
        </li>
    `);

    chatBodyRoom.append(bubble);

    setTimeout(() => {
        chatBodyRoom.scrollTop(chatBodyRoom[0].scrollHeight);
    }, 50);
}


function load_messages(element){
    $(element).html('<div class="nav-toggle-overlay"></div>');
    var requestBody = {
        'web' : true,
        'room_id' : '{{ $info['id'] }}',
        'user_id' : '0',
        '_token' : '{{csrf_token()}}',
    }  
    $.post('{{route('load.messages')}}', requestBody, function(request){
        // console.log(request);
        $(element).html(request.content);
    }).fail(function(jqXHR, textStatus, error){
        alert('error roomload m');
        // console.log(jqXHR['status']);
        // if(jqXHR['status'] == 401){
        //     location.href = '{{route('login')}}'; 
        // }
    })
}
@endif
      </script>
          <script>
            $(function() {
              $('#chatToggle').on('click', function() {
                $('#chatBox').toggle();
              });
              $('#chatClose').on('click', function() {
                $('#chatBox').hide();
              });
            });
          </script>
    @else
    <div class="chat-btn" id="chatToggle" onclick="location.href='{{ route('login') }}'">
        💬
      </div>
    @endif

@if(Auth::check())
<script>

    // ==============================
    // 💬 Chat DOM references
    // ==============================

    const chatBody2 = $('.chat-den');
    const chatInput2 = $('.chat-message');
    const sendBtn2 = $('.btn-squared');
    
    // ==============================
// 💬 Suggested Conversation Starters
// ==============================

const conversationStarters2 = [
    "Hey, how are you?",
    "What's up?",
    "How's your day going?",
    "Nice meeting you!",
    "How have you been?",
    "What are you up to?",
    "How's everything?",
    "Where are you from?",
    "What do you do?",
    "Tell me about yourself.",
    "How was your day?",
    "Got any plans today?",
    "What's new with you?",
    "How's life treating you?",
    "What makes you smile?",
    "What do you enjoy doing?",
    "Are you having a good day?",
    "What's your favorite hobby?",
    "What are you passionate about?",
    "How's your week going?",
    "What's your favorite music?",
    "Do you enjoy travelling?",
    "What's your dream destination?",
    "What's your favorite food?",
    "Are you a morning person?",
    "What's your biggest dream?",
    "What makes you happy?",
    "What's your weekend plan?",
    "Do you like meeting new people?",
    "What's your favorite movie?",
    "Tell me something interesting.",
    "What's your ideal day?",
    "What are you working on?",
    "How do you spend your free time?",
    "What's your favorite place?",
    "Anything exciting happening?",
    "What's your biggest goal?",
    "Do you believe in friendship?",
    "What inspires you?",
    "What's your favorite memory?",
    "How do you relax?",
    "What's something you love?",
    "Are you into adventures?",
    "What's your dream job?",
    "What makes you laugh?",
    "Let's get to know each other!",
    "Can we be friends?",
    "I'd love to know you better.",
    "What's your story?",
    "Glad we connected!"
];


// Create suggested starter container

const chatStartersBox2 = $('<div>', {
    class: 'chat-starters-scroll'
});


// Add CSS

if (!$('#chatStartersStyle2').length) {

    $('head').append(`
        <style id="chatStartersStyle2">

            .chat-starters-scroll {
                display: flex;
                flex-wrap: nowrap;
                gap: 8px;
                overflow-x: auto;
                overflow-y: hidden;
                padding: 10px 2px;
                margin-bottom: 8px;
                scrollbar-width: thin;
                -webkit-overflow-scrolling: touch;
                width: 100%;
            }

            .chat-starters-scroll::-webkit-scrollbar {
                height: 4px;
            }

            .chat-starters-scroll::-webkit-scrollbar-thumb {
                background: #aaa;
                border-radius: 10px;
            }

            .chat-starter-item {
                flex: 0 0 auto;
                white-space: nowrap;
                border: 1px solid #ddd;
                background: #fff;
                color: #444;
                padding: 7px 13px;
                border-radius: 20px;
                font-size: 12px;
                cursor: pointer;
                transition: all .2s ease;
            }

            .chat-starter-item:hover {
                background: #f0f0f0;
                border-color: #aaa;
            }

            .chat-starter-item:disabled {
                opacity: .45;
                cursor: not-allowed;
            }

        </style>
    `);

}


// Randomly display only 5 starters

function renderConversationStarters2() {

    chatStartersBox2.empty();

    const shuffled = [...conversationStarters2];

    for (let i = shuffled.length - 1; i > 0; i--) {

        const j = Math.floor(Math.random() * (i + 1));

        [shuffled[i], shuffled[j]] = [shuffled[j], shuffled[i]];

    }

    shuffled.slice(0, 5).forEach(starter => {

        const btn = $('<button>', {
            type: 'button',
            class: 'chat-starter-item',
            text: starter
        });

        btn.prop('disabled', !chatAccess2 || !chatAccess2.can_send);

        chatStartersBox2.append(btn);

    });

}


// Insert before the chat input

chatInput2.before(chatStartersBox2);


// Handle starter clicks

chatStartersBox2.on('click', '.chat-starter-item', function() {

    if (!chatAccess2 || !chatAccess2.can_send) return;

    if (sendingMessage2) return;

    chatInput2.val($(this).text());

    sendMessage2();

});

    const auth_id = @json(Auth::id());
    const auth_username = @json(Auth::user()->username);

    let firebaseListener = null;
    let chatAccess2 = null;
    let sendingMessage2 = false;


    // ==============================
    // 🔔 Access notification element
    // ==============================

    let chatAccessNotice2 = $('#chatHead .chat-access-notice');

    if (!chatAccessNotice2.length) {

        chatAccessNotice2 = $('<div>', {
            class: 'chat-access-notice small mt-2'
        });

        chatBody2.after(chatAccessNotice2);

    }


    // ==============================
    // 🔒 Apply chat permissions
    // ==============================

    function applyChatAccess2(access) {

        chatAccess2 = access;

        const canSend = access && access.can_send === true;

        chatInput2.prop('disabled', !canSend);
        sendBtn2.prop('disabled', !canSend);
        
        chatStartersBox2.find('.chat-starter-item')
            .prop('disabled', !canSend);

        chatAccessNotice2.removeClass(
            'text-danger text-success text-muted'
        );

        chatAccessNotice2.text('');

        if (!access) {
            return;
        }


        if (access.reason === 'awaiting_response') {

            chatAccessNotice2
                .addClass('text-muted')
                .text(
                    'You have already sent this person a message. ' +
                    'You can send another message when they respond.'
                );

        }

        else if (access.reason === 'daily_limit') {

            chatAccessNotice2
                .addClass('text-danger')
                .text(
                    'You have used your 5 free new conversations today. ' +
                    'Pay to access this profile and continue messaging.'
                );

        }

        else if (access.reason === 'free') {

            chatAccessNotice2
                .addClass('text-success')
                .text(
                    access.free_messages_remaining +
                    ' free new conversation(s) remaining today.'
                );

        }

        else if (access.reason === 'connected') {

            chatAccessNotice2
                .addClass('text-success')
                .text('You can continue this conversation.');

        }


        if (access.reason === 'awaiting_response') {
            chatInput2.attr('placeholder', 'Waiting for response...');
        }

        else if (access.reason === 'daily_limit') {
            chatInput2.attr('placeholder', 'Payment required to start new conversations');
        }

        else {
            chatInput2.attr('placeholder', 'Type a message...');
        }

    }


    // ==============================
    // 🔍 Check access through Laravel
    // ==============================

    function checkChatAccess2() {

        const user_id = localStorage.getItem('chatee_id');

        if (!user_id || user_id == auth_id) {

            chatBody2.html('<li>Invalid chat recipient.</li>');
            return;

        }

        chatAccess2 = null;

        chatInput2.prop('disabled', true);
        sendBtn2.prop('disabled', true);

        $.ajax({

            url: "{{ route('chat.access') }}",

            type: 'POST',

            data: {
                _token: '{{ csrf_token() }}',
                receiver_id: user_id
            },

            success: function(response) {

                if (response.status !== 'success') {

                    chatBody2.html(
                        '<li>Unable to check chat permissions.</li>'
                    );

                    return;

                }

                applyChatAccess2(response.chat_access);

                // Allow users to view existing conversations
                // even when they cannot send another message.

                startChat();

            },

            error: function() {

                chatBody2.html(
                    '<li>Unable to connect. Please try again.</li>'
                );

                chatInput2.prop('disabled', true);
                sendBtn2.prop('disabled', true);

            }

        });

    }


    // ==============================
    // ⚡ When modal opens → load chat
    // ==============================

    $('#chatHead').on('shown.bs.modal', function () {

        var avatar = localStorage.getItem('chatee_avatar');
        var username = localStorage.getItem('chatee_username');

        $('#chatHead .chat-avatar').attr('src', avatar);

        $('#chatHead .username').text(username);

        chatBody2.html('<li>Loading chat...</li>');

        chatAccessNotice2.text('');

        checkChatAccess2();
        
        renderConversationStarters2();

    });


    // ==============================
    // 🛑 Stop listening when modal closes
    // ==============================

    $('#chatHead').on('hidden.bs.modal', function () {

        if (firebaseListener) {

            firebaseListener.off();

            firebaseListener = null;

        }

        chatBody2.html('');

        chatAccessNotice2.text('');

        chatAccess2 = null;

        chatInput2.prop('disabled', false);

        sendBtn2.prop('disabled', false);

    });


    // ==============================
    // 🔥 Start Chat (Single Channel)
    // ==============================

    function startChat() {

        const user_id = localStorage.getItem('chatee_id');

        let channel = '';

        if (auth_id > user_id) {

            channel = user_id + '-' + auth_id;

        } else {

            channel = auth_id + '-' + user_id;

        }

        console.log('New channel: ' + channel);

        if (!channel) return;


        // Remove old listener.

        if (firebaseListener) {

            firebaseListener.off();

            firebaseListener = null;

        }


        firebaseListener = db.ref('chat')
            .orderByChild('channel')
            .equalTo(channel);


        chatBody2.html('');


        firebaseListener.on('child_added', snapshot => {

            const msg = snapshot.val();

            addMessageToUI2(msg);

        });

    }


    // ==============================
    // 🟢 User online indicator
    // ==============================

    const userStatusRef2 = db.ref('/status/' + auth_id);

    const connectedRef2 = db.ref('.info/connected');

    connectedRef2.on('value', snapshot => {

        if (!snapshot.val()) return;

        userStatusRef2.onDisconnect().set({

            online: false,

            lastSeen: new Date().toISOString()

        });

        userStatusRef2.set({

            online: true,

            lastSeen: new Date().toISOString()

        });

    });


    // ==============================
    // 📤 Send message
    // ==============================

    sendBtn2.off('click.chatAccess')
        .on('click.chatAccess', sendMessage2);


    chatInput2.off('keypress.chatAccess')
        .on('keypress.chatAccess', function(e) {

            if (e.which === 13) {

                e.preventDefault();

                sendMessage2();

            }

        });


    function sendMessage2() {

        const text = chatInput2.val().trim();

        if (!text) return;

        if (sendingMessage2) return;


        // Frontend check.
        // Laravel will independently validate this again.

        if (!chatAccess2 || !chatAccess2.can_send) {

            return;

        }


        const user_id = localStorage.getItem('chatee_id');

        let channel = '';

        if (auth_id > user_id) {

            channel = user_id + '-' + auth_id;

        } else {

            channel = auth_id + '-' + user_id;

        }


        sendingMessage2 = true;

        sendBtn2.prop('disabled', true);


        // ==============================
        // First save through Laravel
        // ==============================

        $.ajax({

            url: "{{ route('new.message') }}",

            type: 'POST',

            data: {

                _token: '{{ csrf_token() }}',

                user_id: auth_id,

                receiver_id: user_id,

                room_id: 0,

                message: text

            },

            success: function(response) {

                if (response.status !== 'success') {

                    if (response.chat_access) {

                        applyChatAccess2(response.chat_access);

                    }

                    alert(response.message || 'Unable to send message.');

                    return;

                }


                // ==============================
                // Laravel approved the message.
                // Now push to Firebase.
                // ==============================

                const msg = {

                    text: text,

                    channel: channel,

                    sender: auth_id,

                    name: auth_username,

                    timestamp: new Date().toISOString()

                };


                db.ref('chat').push(msg)
                    .catch(function(error) {

                        console.error(
                            'Firebase message error:',
                            error
                        );

                    });


                // Clear input.

                chatInput2.val('');


                // Laravel returns the updated access.
                // The first stranger message will now
                // put this conversation on hold.

                if (response.chat_access) {

                    applyChatAccess2(response.chat_access);

                }

            },

            error: function(xhr) {

                console.error(xhr.responseText);

                alert('Unable to send message. Please try again.');

            },

            complete: function() {

                sendingMessage2 = false;

                // Re-enable only if Laravel allows it.

                if (chatAccess2 && chatAccess2.can_send) {

                    sendBtn2.prop('disabled', false);

                }

            }

        });

    }


    // ==============================
    // 🗨 Render message bubble
    // ==============================

    function addMessageToUI2(msg) {

        const isMine = msg.sender == auth_id;

        const time = new Date(msg.timestamp).toLocaleTimeString([], {

            hour: '2-digit',

            minute: '2-digit'

        });


        // Construct safely to avoid HTML injection.

        const bubble = $('<li>', {

            class: (isMine ? 'sent' : 'received') + ' mb-2'

        });


        const messageDiv = $('<div>', {

            class: 'message ' + (isMine ? 'sent' : 'received')

        });


        messageDiv.append(
            $('<span>').text(msg.text || '')
        );


        messageDiv.append(

            $('<span>', {

                class: 'timestamp ' + (isMine ? 'text-white' : '')

            }).text(time)

        );


        bubble.append(messageDiv);

        chatBody2.append(bubble);


        // Auto-scroll.

        setTimeout(() => {

            chatBody2.scrollTop(chatBody2[0].scrollHeight);

        }, 50);

    }

</script>
@endif


</body>
</html>
