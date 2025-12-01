// AI Learning Hub - AI Chat JavaScript
document.addEventListener('DOMContentLoaded', function () {
    // Elements
    const chatInput = document.querySelector('.chat-input');
    const sendBtn = document.querySelector('.send-btn');
    const chatForm = document.getElementById('chatForm');
    const chatMessages = document.getElementById('chatMessages');
    const actionBtns = document.querySelectorAll('.action-btn');

    // tự động điều chỉnh chiều cao của ô nhập liệu để phù hợp với nội dung người dùng nhập vào.
    if (chatInput) {
        chatInput.addEventListener('input', function () {
            this.style.height = 'auto';
            this.style.height = this.scrollHeight + 'px';

            // Enable/disable send button nghĩa là kích hoạt / vô hiệu hóa nút gửi dựa trên việc có văn bản trong ô nhập liệu hay không.
            sendBtn.disabled = this.value.trim() === '';
        });

        // Handle Enter key
        chatInput.addEventListener('keydown', function (e) {
            if (e.key === 'Enter' && !e.shiftKey) {
                e.preventDefault();
                if (this.value.trim() && !sendBtn.disabled) {
                    chatForm.submit();
                }
            }
        });
    }

    // Form submission with loading state
    if (chatForm) {
        chatForm.addEventListener('submit', function (e) {
            const message = chatInput.value.trim();

            if (!message) {
                e.preventDefault();
                return;
            }

            // Show loading state
            sendBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
            sendBtn.disabled = true;
            chatInput.readOnly = true;

            // Add user message to chat immediately
            addUserMessage(message);

            // Show typing indicator
            showTypingIndicator();

            // Clear input
            // chatInput.value = '';
            chatInput.style.height = 'auto';
        });
    }

    // Action buttons
    actionBtns.forEach((btn) => {
        btn.addEventListener('click', function () {
            const title = this.getAttribute('title');
            showNotification(`Tính năng "${title}" đang phát triển`, 'info');
        });
    });

    // Auto-scroll to bottom
    function scrollToBottom() {
        if (chatMessages) {
            chatMessages.scrollTop = chatMessages.scrollHeight;
        }
    }

    // Add user message to chat
    function addUserMessage(message) {
        if (!chatMessages) return;

        const messageHTML = `
            <div class="message user-message">
                <div class="message-content">
                    <div class="message-bubble">
                        ${escapeHtml(message)}
                    </div>
                </div>
                <div class="message-avatar">
                    <i class="fas fa-user"></i>
                </div>
            </div>
        `;

        chatMessages.insertAdjacentHTML('beforeend', messageHTML);
        scrollToBottom();
    }

    // Show typing indicator
    function showTypingIndicator() {
        if (!chatMessages) return;

        const typingHTML = `
            <div class="message ai-message typing-message">
                <div class="message-avatar">
                    <i class="fas fa-robot"></i>
                </div>
                <div class="message-content">
                    <div class="message-bubble">
                        <div class="typing-indicator">
                            <span></span>
                            <span></span>
                            <span></span>
                        </div>
                    </div>
                </div>
            </div>
        `;

        chatMessages.insertAdjacentHTML('beforeend', typingHTML);
        scrollToBottom();
    }

    // Escape HTML
    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    // Scroll to bottom on page load
    scrollToBottom();

    // Notification system
    function showNotification(message, type = 'info') {
        // Remove existing notifications
        const existingNotifications = document.querySelectorAll('.chat-notification');
        existingNotifications.forEach((notif) => notif.remove());

        const notification = document.createElement('div');
        notification.className = `chat-notification notification-${type}`;
        notification.innerHTML = `
            <div class="notification-content">
                <i class="fas ${getNotificationIcon(type)}"></i>
                <span>${message}</span>
            </div>
            <button class="notification-close">
                <i class="fas fa-times"></i>
            </button>
        `;

        // Add notification styles
        notification.style.cssText = `
            position: fixed;
            top: 20px;
            right: 20px;
            background: white;
            border-radius: 10px;
            padding: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
            z-index: 9999;
            max-width: 350px;
            border-left: 4px solid ${getNotificationColor(type)};
            transform: translateX(100%);
            transition: transform 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: space-between;
        `;

        const notificationContent = notification.querySelector('.notification-content');
        notificationContent.style.cssText = `
            display: flex;
            align-items: center;
            gap: 10px;
            flex: 1;
        `;

        const notificationClose = notification.querySelector('.notification-close');
        notificationClose.style.cssText = `
            background: none;
            border: none;
            cursor: pointer;
            color: var(--light-text);
            padding: 5px;
            border-radius: 3px;
            transition: background 0.3s ease;
        `;

        document.body.appendChild(notification);

        // Animate in
        setTimeout(() => {
            notification.style.transform = 'translateX(0)';
        }, 100);

        // Auto remove
        setTimeout(() => {
            notification.style.transform = 'translateX(100%)';
            setTimeout(() => {
                if (document.body.contains(notification)) {
                    notification.remove();
                }
            }, 300);
        }, 3000);

        // Close button
        notificationClose.addEventListener('click', () => {
            notification.style.transform = 'translateX(100%)';
            setTimeout(() => {
                if (document.body.contains(notification)) {
                    notification.remove();
                }
            }, 300);
        });
    }

    function getNotificationIcon(type) {
        switch (type) {
            case 'success':
                return 'fa-check-circle';
            case 'warning':
                return 'fa-exclamation-triangle';
            case 'error':
                return 'fa-times-circle';
            default:
                return 'fa-info-circle';
        }
    }

    function getNotificationColor(type) {
        switch (type) {
            case 'success':
                return '#48bb78';
            case 'warning':
                return '#ed8936';
            case 'error':
                return '#f56565';
            default:
                return '#667eea';
        }
    }
});

// Global function for suggestion buttons
function setSuggestion(text) {
    const chatInput = document.querySelector('.chat-input');
    const sendBtn = document.querySelector('.send-btn');

    if (chatInput) {
        chatInput.value = text;
        chatInput.style.height = 'auto';
        chatInput.style.height = chatInput.scrollHeight + 'px';
        chatInput.focus();

        // Enable send button
        if (sendBtn) {
            sendBtn.disabled = false;
        }
    }
}
chatForm.addEventListener('submit', function (e) {
    e.preventDefault(); 

    const message = chatInput.value.trim();
    if (!message) return;

    addUserMessage(message);
    showTypingIndicator();

    fetch('/ai-chat', {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({ message })
    })
    .then(res => res.text())
    .then(response => {
        removeTypingIndicator();
        addAiMessage(response);
    });
});

function addAiMessage(text) {
    const html = `
        <div class="message ai-message">
            <div class="message-avatar"><i class="fas fa-robot"></i></div>
            <div class="message-content">
                <div class="message-bubble">${text}</div>
            </div>
        </div>
    `;
    chatMessages.insertAdjacentHTML("beforeend", html);
    scrollToBottom();
}

function removeTypingIndicator() {
    const typingDiv = document.querySelector(".typing-message");
    if (typingDiv) typingDiv.remove();
}