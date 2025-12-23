/**
 * Echo exposes an expressive API for subscribing to channels and listening
 * for events that are broadcast by Laravel. Echo and event broadcasting
 * allow your team to quickly build robust real-time web applications.
 */

import './echo';


function scrollToBottom() {
    const container = document.getElementById('messages-container');
    if (container) {
        container.scrollTop = container.scrollHeight;
    }
}

document.addEventListener('livewire:initialized', () => {
    // Scroll to bottom on initial load
    scrollToBottom();

    // Scroll to bottom after Livewire updates
    Livewire.hook('morph.updated', () => {
        scrollToBottom();
    });

    // Scroll to bottom when user is selected (important for mobile)
    Livewire.on('userSelected', () => {
        // Use setTimeout to wait for DOM to update and container to be visible
        setTimeout(() => {
            scrollToBottom();
        }, 100);
    });

    Livewire.on('userTyping', (event) => {
        // console.log(event);

        window.Echo.private(`chat.${event.selectedUserID}`)
            .whisper('typing', {
                userID: event.userID,
                userName: event.userName
            });
    });

    window.Echo.private(`chat.{{ $loginID }}`)
        .listenForWhisper('typing', (event) => {
            var t = document.getElementById('typing-indicator');
            t.innerHTML = `${event.userName} is typing<span class="typing-dots"><span></span><span></span><span></span></span>`;

            setTimeout(() => {
                t.innerHTML = '';
            }, 2000);
        });
});