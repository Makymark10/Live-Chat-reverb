<div>
    <div class="relative mb-6 w-full">
        <flux:heading size="xl" level="1">{{ __('Chat') }}</flux:heading>
        <flux:subheading size="lg" class="mb-6">{{ __('Manage your profile and account settings') }}
        </flux:subheading>
        {{-- <flux:separator variant="subtle" /> --}}
    </div>
    <div
        class="mx-auto max-w-full rounded-2xl border border-slate-200 bg-slate-50 dark:border-neutral-800 dark:bg-neutral-900">
        <div
            class="flex h-[calc(100vh-200px)] min-h-[500px] flex-col rounded-xl bg-white shadow-sm dark:bg-neutral-900 dark:shadow-none md:h-[600px] md:flex-row md:gap-0 md:overflow-hidden md:p-0">
            {{-- left: user list --}}
            <aside
                class="h-full flex-1 rounded-2xl border-slate-200 bg-slate-50 dark:border-neutral-800 dark:bg-neutral-950 md:flex-none md:w-72 md:overflow-y-auto md:rounded-none md:rounded-l-2xl md:border-r {{ $selectedUser ? 'hidden md:block' : 'block' }}">
                <header
                    class="border-b border-slate-200 bg-slate-50 px-4 py-3 dark:border-neutral-800 dark:bg-neutral-950">
                    <p class="text-sm font-semibold text-slate-700 dark:text-neutral-200">Conversations</p>
                </header>
                <div class="flex flex-col gap-1 p-2">
                    @forelse ($users as $user)
                        <div wire:click='selectUser({{ $user->id }})'
                            class="cursor-pointer">
                            <div
                                class="group flex items-center gap-3 rounded-xl border-2 px-3 py-2.5 transition-all duration-200
                                {{ $selectedUser && $selectedUser->id === $user->id 
                                    ? 'border-blue-500 bg-blue-50 shadow-sm dark:border-blue-500 dark:bg-blue-950/50' 
                                    : 'border-transparent bg-white hover:border-slate-200 hover:bg-slate-50 hover:shadow-sm dark:bg-neutral-900 dark:hover:border-neutral-700 dark:hover:bg-neutral-800' }}">
                                {{-- Avatar with initials --}}
                                <div class="relative shrink-0">
                                    <div class="flex h-10 w-10 items-center justify-center rounded-full text-sm font-semibold uppercase
                                        {{ $selectedUser && $selectedUser->id === $user->id 
                                            ? 'bg-blue-500 text-white' 
                                            : 'bg-gradient-to-br from-slate-200 to-slate-300 text-slate-600 group-hover:from-blue-100 group-hover:to-blue-200 group-hover:text-blue-600 dark:from-neutral-700 dark:to-neutral-600 dark:text-neutral-300 dark:group-hover:from-blue-900 dark:group-hover:to-blue-800 dark:group-hover:text-blue-300' }}">
                                        {{ strtoupper(substr($user->name, 0, 2)) }}
                                    </div>
                                    {{-- Online indicator --}}
                                    <span class="absolute bottom-0 right-0 h-3 w-3 rounded-full border-2 border-white bg-green-500 dark:border-neutral-900"></span>
                                </div>
                                {{-- User info --}}
                                <div class="min-w-0 flex-1">
                                    <p class="truncate text-sm font-medium {{ $selectedUser && $selectedUser->id === $user->id ? 'text-blue-700 dark:text-blue-300' : 'text-slate-900 dark:text-neutral-100' }}">
                                        {{ $user->name }}
                                    </p>
                                    <p class="truncate text-xs {{ $selectedUser && $selectedUser->id === $user->id ? 'text-blue-500 dark:text-blue-400' : 'text-slate-500 dark:text-neutral-400' }}">
                                        {{ $user->email }}
                                    </p>
                                </div>
                                {{-- Arrow indicator --}}
                                <div class="shrink-0 text-slate-400 dark:text-neutral-500">
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                                    </svg>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="flex flex-col items-center justify-center py-12 text-center">
                            <svg class="h-12 w-12 text-slate-300 dark:text-neutral-600" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" />
                            </svg>
                            <p class="mt-3 text-sm font-medium text-slate-500 dark:text-neutral-400">No users available</p>
                            <p class="mt-1 text-xs text-slate-400 dark:text-neutral-500">Start by adding some contacts</p>
                        </div>
                    @endforelse
                </div>
            </aside>

            {{-- right: chat area --}}
            <section
                class="flex h-full min-h-0 flex-1 flex-col overflow-hidden rounded-2xl border-slate-200 bg-white dark:border-neutral-800 dark:bg-neutral-900 md:rounded-none md:rounded-r-2xl md:border-none {{ $selectedUser ? 'block' : 'hidden md:flex' }}">
                @if ($selectedUser)
                <header
                    class="flex shrink-0 items-center gap-3 border-b border-slate-200 px-4 py-3 dark:border-neutral-800 md:px-6 md:py-4">
                    {{-- Back button (mobile only) --}}
                    <button wire:click="deselectUser" type="button" class="flex h-9 w-9 items-center justify-center rounded-full bg-slate-100 text-slate-600 transition hover:bg-slate-200 dark:bg-neutral-800 dark:text-neutral-300 dark:hover:bg-neutral-700 md:hidden">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                        </svg>
                    </button>
                    {{-- User avatar --}}
                    <div class="relative shrink-0">
                        <div class="flex h-10 w-10 items-center justify-center rounded-full bg-blue-500 text-sm font-semibold uppercase text-white">
                            {{ strtoupper(substr($selectedUser->name, 0, 2)) }}
                        </div>
                        <span class="absolute bottom-0 right-0 h-3 w-3 rounded-full border-2 border-white bg-green-500 dark:border-neutral-900"></span>
                    </div>
                    {{-- User info --}}
                    <div class="min-w-0 flex-1">
                        <p class="truncate text-base font-semibold text-slate-900 dark:text-neutral-100">{{ $selectedUser->name }}</p>
                        <p class="truncate text-xs text-green-600 dark:text-green-400">Active now</p>
                    </div>
                </header>
                <div id="messages-container" class="flex-1 space-y-4 overflow-y-auto bg-slate-50/70 px-4 py-4 dark:bg-neutral-950 md:space-y-5 md:px-6 md:py-6">
                    @foreach ($messages as $message)
                        @if ($message->sender_id === auth()->id())
                            <div class="flex justify-end">
                                <div
                                    class="max-w-full rounded-2xl rounded-tr-sm bg-blue-500 px-4 py-3 text-sm font-medium text-white shadow sm:max-w-xs">
                                    {{ $message->message }}
                                </div>
                            </div>
                        @else
                            <div class="flex justify-start">
                                <div
                                    class="max-w-full rounded-2xl rounded-tl-sm bg-white px-4 py-3 text-sm font-medium text-slate-700 shadow sm:max-w-xs">
                                    {{ $message->message }}
                                </div>
                            </div>
                        @endif
                    @endforeach
                </div>

                {{-- typing the user --}}
                <div id="typing-indicator" class="shrink-0 bg-transparent px-4 py-1 text-sm italic text-gray-500 md:px-6 md:py-2"></div>

                <footer
                    class="shrink-0 border-t border-slate-200 bg-white px-3 py-3 dark:border-neutral-800 dark:bg-neutral-900 md:px-4 md:py-4">
                    <form wire:submit='submit' class="flex items-center gap-2 md:gap-3">
                        <div class="relative flex-1">
                            <input wire:model.live="newMessage" type="text" placeholder="Type your message..."
                                class="h-10 w-full rounded-full border border-slate-200 bg-white px-4 text-sm text-slate-700 shadow-inner focus:border-blue-400 focus:outline-none focus:ring-2 focus:ring-blue-100 dark:border-neutral-700 dark:bg-neutral-950 dark:text-neutral-100 dark:shadow-none dark:focus:border-blue-400 dark:focus:ring-blue-200 md:h-12" />
                        </div>
                        <button type="submit"
                            class="h-10 shrink-0 rounded-full bg-blue-500 px-4 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-600 dark:bg-blue-600 dark:hover:bg-blue-500 md:h-12 md:px-6">Send</button>
                    </form>
                </footer>
                @else
                {{-- No user selected indicator --}}
                <div class="flex flex-1 flex-col items-center justify-center bg-slate-50/70 px-4 py-8 dark:bg-neutral-950">
                    <div class="text-center">
                        <svg class="mx-auto h-12 w-12 text-slate-300 dark:text-neutral-600 md:h-16 md:w-16" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8.625 12a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H8.25m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H12m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0h-.375M21 12c0 4.556-4.03 8.25-9 8.25a9.764 9.764 0 01-2.555-.337A5.972 5.972 0 015.41 20.97a5.969 5.969 0 01-.474-.065 4.48 4.48 0 00.978-2.025c.09-.457-.133-.901-.467-1.226C3.93 16.178 3 14.189 3 12c0-4.556 4.03-8.25 9-8.25s9 3.694 9 8.25z" />
                        </svg>
                        <h3 class="mt-3 text-base font-semibold text-slate-700 dark:text-neutral-300 md:mt-4 md:text-lg">No conversation selected</h3>
                        <p class="mt-1 text-xs text-slate-500 dark:text-neutral-400 md:mt-2 md:text-sm">Select a user from the list to start chatting</p>
                    </div>
                </div>
                @endif
            </section>
        </div>
    </div>
</div>

<script>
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
</script>
