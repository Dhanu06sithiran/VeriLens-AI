@extends('layouts.user')

@section('content')
<style>
    .chat-container {
        display: flex;
        flex-direction: column;
        height: 75vh;
        max-height: 800px;
        background: #fff;
        border-radius: 16px;
        box-shadow: 0 10px 30px -5px rgba(0, 0, 0, 0.05);
        border: 1px solid #E5EAF3;
        overflow: hidden;
    }
    .chat-header {
        background: linear-gradient(135deg, #2563EB, #1E40AF);
        padding: 20px;
        color: white;
        display: flex;
        align-items: center;
        gap: 12px;
    }
    .chat-header h3 {
        margin: 0;
        font-size: 1.2rem;
        font-weight: 600;
    }
    .chat-messages {
        flex: 1;
        padding: 24px;
        overflow-y: auto;
        display: flex;
        flex-direction: column;
        gap: 16px;
        background: #F8FAFC;
    }
    .message {
        max-width: 80%;
        padding: 14px 18px;
        border-radius: 16px;
        line-height: 1.5;
        font-size: 0.95rem;
        word-wrap: break-word;
    }
    .message.bot {
        align-self: flex-start;
        background: #fff;
        border: 1px solid #E5EAF3;
        color: #1E293B;
        border-bottom-left-radius: 4px;
    }
    .message.user {
        align-self: flex-end;
        background: #2563EB;
        color: #fff;
        border-bottom-right-radius: 4px;
    }
    .chat-input-area {
        padding: 20px;
        background: #fff;
        border-top: 1px solid #E5EAF3;
        display: flex;
        gap: 12px;
        align-items: center;
    }
    .chat-input {
        flex: 1;
        padding: 14px 20px;
        border: 1.5px solid #E5EAF3;
        border-radius: 30px;
        outline: none;
        font-size: 0.95rem;
        font-family: inherit;
        transition: border-color 0.2s;
    }
    .chat-input:focus {
        border-color: #2563EB;
    }
    .send-btn {
        background: #2563EB;
        color: white;
        border: none;
        width: 48px;
        height: 48px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: transform 0.2s, background 0.2s;
    }
    .send-btn:hover {
        background: #1D4ED8;
        transform: scale(1.05);
    }
    .send-btn:disabled {
        background: #9CA3AF;
        cursor: not-allowed;
        transform: none;
    }
    .typing-indicator {
        display: none;
        align-self: flex-start;
        background: #fff;
        border: 1px solid #E5EAF3;
        padding: 14px 18px;
        border-radius: 16px;
        border-bottom-left-radius: 4px;
        gap: 6px;
        align-items: center;
    }
    .dot {
        width: 8px;
        height: 8px;
        background: #94A3B8;
        border-radius: 50%;
        animation: typing 1.4s infinite ease-in-out;
    }
    .dot:nth-child(1) { animation-delay: 0s; }
    .dot:nth-child(2) { animation-delay: 0.2s; }
    .dot:nth-child(3) { animation-delay: 0.4s; }
    @keyframes typing {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-4px); }
    }
</style>

<div class="animate-fade-in">
    <h2 style="color: #1E2D4E; margin-bottom: 24px; font-size: 1.6rem; font-weight: 700;">AI News Chatbot</h2>
    
    <div class="chat-container">
        <div class="chat-header">
            <span style="font-size: 1.5rem;">🤖</span>
            <div>
                <h3>News AI Assistant</h3>
                <div style="font-size: 0.8rem; opacity: 0.9;">Ask me about current events or verify news claims</div>
            </div>
        </div>
        
        <div class="chat-messages" id="chatMessages">
            <div class="message bot">
                Hello! I'm your News AI Assistant. I can help you verify news claims, summarize current events, and answer questions related to the news. How can I help you today?
            </div>
        </div>
        
        <div class="typing-indicator" id="typingIndicator">
            <div class="dot"></div>
            <div class="dot"></div>
            <div class="dot"></div>
        </div>

        <form class="chat-input-area" id="chatForm">
            <input type="text" id="chatInput" class="chat-input" placeholder="Type your news-related question here..." autocomplete="off" required>
            <button type="submit" class="send-btn" id="sendBtn">
                <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path></svg>
            </button>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const chatForm = document.getElementById('chatForm');
    const chatInput = document.getElementById('chatInput');
    const chatMessages = document.getElementById('chatMessages');
    const typingIndicator = document.getElementById('typingIndicator');
    const sendBtn = document.getElementById('sendBtn');
    
    // Add CSRF token for fetch requests
    const csrfToken = '{{ csrf_token() }}';

    function appendMessage(text, sender) {
        const msgDiv = document.createElement('div');
        msgDiv.className = `message ${sender}`;
        msgDiv.textContent = text;
        chatMessages.appendChild(msgDiv);
        chatMessages.scrollTop = chatMessages.scrollHeight;
    }

    chatForm.addEventListener('submit', async function(e) {
        e.preventDefault();
        
        const message = chatInput.value.trim();
        if (!message) return;
        
        // Append user message
        appendMessage(message, 'user');
        chatInput.value = '';
        
        // Disable input and show typing
        chatInput.disabled = true;
        sendBtn.disabled = true;
        
        chatMessages.appendChild(typingIndicator);
        typingIndicator.style.display = 'flex';
        chatMessages.scrollTop = chatMessages.scrollHeight;
        
        try {
            const response = await fetch('/user/chat/send', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ message: message })
            });
            
            const data = await response.json();
            
            // Hide typing
            typingIndicator.style.display = 'none';
            chatMessages.removeChild(typingIndicator);
            
            if (response.ok && data.reply) {
                appendMessage(data.reply, 'bot');
            } else {
                appendMessage("Sorry, I encountered an error connecting to the AI. Please try again.", 'bot');
            }
        } catch (error) {
            console.error("Chat error:", error);
            typingIndicator.style.display = 'none';
            if(typingIndicator.parentNode === chatMessages) {
                chatMessages.removeChild(typingIndicator);
            }
            appendMessage("Sorry, there was a network error. Please try again.", 'bot');
        } finally {
            chatInput.disabled = false;
            sendBtn.disabled = false;
            chatInput.focus();
        }
    });
});
</script>
@endsection
