

<style>
    /* Import Google Fonts for Open Sans (body) */
    @import url('https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600&display=swap');

    *,
    *::before,
    *::after {
        box-sizing: border-box;
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(10px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    #chat-app {
        flex-grow: 1;
        display: flex;
        margin: 0 auto;
        background: white;
        border-radius: 1.5rem;
        overflow: hidden;
        height: 100dvh-100px;
    }

    #chat-container {
        width: 100%;
    }

    #header {
        background: darkblue;
        min-width: 100dvh;
    }

    @keyframes slideInHeader {
        from {
            transform: translate(-50%, -20px);
            opacity: 0;
        }

        to {
            transform: translate(-50%, 0);
            opacity: 1;
        }
    }

    #header span {
        font-size: clamp(1.25rem, 4vw, 1.75rem);
        flex: 1;
        text-align: center;
        transition: transform 0.3s ease;
    }

    #header img {
        max-height: clamp(2rem, 10vw, 4rem);
    }

    #new-chat-button {
        background: rgba(255, 255, 255, 0.2);
        color: #ffffff;
        border: none;
        border-radius: 1.5rem;
        padding: clamp(0.5rem, 2vw, 0.75rem) clamp(1rem, 3vw, 1.5rem);
        font-size: clamp(0.75rem, 2.5vw, 0.875rem);
        font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        /* System UI or SF Pro */
        font-weight: 500;
        /* Medium weight for buttons */
        cursor: pointer;
        transition: transform 0.2s ease, background 0.2s ease;
    }

    #new-chat-button:hover {
        transform: scale(1.05);
        background: rgba(255, 255, 255, 0.3);
    }

    #chat-container {
        flex-grow: 1;
        display: flex;
        flex-direction: column;
        background: #0B141A;
        overflow: hidden;
        /* padding-top: clamp(5rem, 15vw, 6.5rem); */
    }

    #chat-messages::-webkit-scrollbar {
        display: none;
    }

    .message {
        display: flex;
        align-items: flex-end;
        margin: 0.75rem 0;
        animation: slideInMessage 0.3s ease-out;
    }

    @keyframes slideInMessage {
        from {
            opacity: 0;
            transform: translateY(10px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    [dir="rtl"] .message {
        flex-direction: row-reverse;
    }

    .user-message {
        justify-content: flex-end;
    }

    .bot-message {
        justify-content: flex-start;
        align-items: flex-start;
    }

    .message-content {
        max-width: 75%;
        padding: 0.75rem 1.25rem;
        border-radius: 18px;
        font-family: 'Open Sans', sans-serif;
        font-size: 1.05rem;
        line-height: 1.6;
        white-space: pre-wrap;
        font-weight: 400;
        /* Regular weight for messages */
    }

    .user-message .message-content {
        background: #F38E8E;
        color: #121212;
        border-bottom-right-radius: 4px;
    }

    .bot-message .message-content {
        background: #ffffff;
        color: #121212;
        border-bottom-left-radius: 4px;
    }

    .price-table {
        width: 100%;
        border-collapse: collapse;
        color: #E0E0E0;
        border-radius: 12px;
        background: #1C2526;
        animation: fadeInTable 0.5s ease-out;
        font-family: 'Open Sans', sans-serif;
        font-weight: 400;
    }

    @keyframes fadeInTable {
        from {
            opacity: 0;
        }

        to {
            opacity: 1;
        }
    }

    .price-table th,
    .price-table td {
        padding: 1rem;
        text-align: left;
        border-bottom: 1px solid #2A2F32;
    }

    .price-table th {
        background: #F38E8E;
        color: #121212;
        font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        /* System UI or SF Pro */
        font-weight: 600;
        /* Medium weight for table headers */
    }

    .price-table-container {
        overflow-x: auto;
        margin: 0.75rem 0;
    }

    .profile-circle {
        width: 3rem;
        height: 3rem;
        border-radius: 50%;
        margin: 0 0.75rem;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        animation: scaleIn 0.3s ease-out;
    }

    .bot-message .profile-circle {
        background: #ffffff;
        border: 2px solid #ff0000;
    }

    .profile-circle img {
        width: 100%;
        height: 100%;
        object-fit: contain;
        border-radius: 50%;
    }

    @keyframes scaleIn {
        from {
            transform: scale(0.8);
            opacity: 0;
        }

        to {
            transform: scale(1);
            opacity: 1;
        }
    }

    .input-wrapper {
        position: sticky;
        bottom: 0;
        margin: 1rem;
        display: flex;
        align-items: center;
        /* background: #1C2526; */
        border-radius: 22px;
        padding: 0.5rem;
        transition: transform 0.2s ease;
    }

    .input-wrapper:focus-within {
        transform: scale(1.02);
    }

    #user-input {
        width: 100%;
        border: none;
        outline: none;
        padding: 0.75rem 1.25rem;
        font-size: 1rem;
        color: #E0E0E0;
        background: transparent;
        border-radius: 18px;
        resize: none;
        min-height: 2.5rem;
        max-height: 8rem;
        font-family: 'Open Sans', sans-serif;
        font-weight: 400;
        /* Regular weight for input */
    }

    #user-input::placeholder {
        color: #8A929A;
    }

    #send-button {
        display: none;
        background: #F38E8E;
        color: #ffffff;
        border: none;
        width: 2.25rem;
        height: 2.25rem;
        border-radius: 50%;
        cursor: pointer;
        margin-right: 0.75rem;
        font-size: 1rem;
        transition: transform 0.2s ease;
    }

    #send-button.active {
        display: inline-block;
        animation: popIn 0.3s ease-out;
    }

    @keyframes popIn {
        from {
            transform: scale(0.5);
            opacity: 0;
        }

        to {
            transform: scale(1);
            opacity: 1;
        }
    }

    #typing-indicator {
        display: none;
        padding: 0.75rem 1.25rem;
        margin: 0.75rem 0 0.75rem 3.25rem;
        max-width: 75%;
        background: #ffffff;
        color: #121212;
        border-radius: 18px;
        border-bottom-left-radius: 4px;
        font-size: 1rem;
        font-family: 'Open Sans', sans-serif;
        font-weight: 400;
    }

    @media (prefers-reduced-motion: reduce) {

        body,
        #header,
        .message,
        .price-table,
        .profile-circle,
        .input-wrapper,
        #send-button {
            animation: none;
            transition: none;
        }
    }

    .debug-visible {
        border: 2px solid red !important;
    }

    #chat-messages {
        flex-grow: 1;
        overflow-y: auto;
        padding: 2rem;
        scrollbar-width: none;
        background: white;
        width: 100%;
        margin: auto;
    }

    #chat-app {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
    }

    #chat-wrapper {
        display: flex;
        justify-content: center;
        /* Horizontal center */
        align-items: center;
        /* Vertical center */
        height: 100vh;
        /* Full viewport height */
        background-color: #f5f5f5;
        /* Optional: background */
    }


    @media (max-width: 991px) {
        #chat-app {
            max-width: 100%;
        }
    }

    @media (min-width: 992px) {
        #chat-app {
            max-width: 100%;
        }
    }


    @media (max-width: 640px) {
        #chat-app {
            margin: 0;
            border-radius: 0;
        }

        #header {
            padding: 0.75rem 1rem;
        }

        #header span {
            font-size: clamp(0.875rem, 3.5vw, 1.25rem);
            overflow-wrap: break-word;
            line-height: 1.2;
            margin: 0 0.5rem;
        }

        #chat-messages {
            padding: 1rem;
        }

        .message-content {
            max-width: 85%;
            font-size: 0.95rem;
        }

        .price-table th,
        .price-table td {
            padding: 0.75rem;
            font-size: 0.875rem;
        }

        .profile-circle {
            width: 2.5rem;
            height: 2.5rem;
            flex-shrink: 0;
        }

        .profile-circle img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            border-radius: 50%;
        }

        .input-wrapper {
            margin: 0.75rem;
            padding: 0.375rem;
        }

        #user-input {
            font-size: 0.9375rem;
        }

        #send-button {
            width: 2rem;
            height: 2rem;
        }
    }
</style>
