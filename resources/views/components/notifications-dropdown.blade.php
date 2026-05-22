<div x-data="notificationManager()" class="relative" @keydown.escape.window="open = false">
    <!-- Bell Button -->
    <button @click="open = !open" @click.outside="open = false" type="button" class="relative p-2 text-slate-500 hover:bg-slate-50 rounded-full transition-colors focus:outline-none focus:ring-2 focus:ring-primary/20">
        <span class="material-symbols-outlined">notifications</span>
        
        <!-- Unread Badge -->
        <span x-show="unreadCount > 0" style="display: none;" 
              class="absolute top-1 right-1 w-4 h-4 bg-red-500 rounded-full border-2 border-white flex items-center justify-center text-[9px] font-bold text-white shadow-sm"
              x-text="badgeText">
        </span>
    </button>

    <!-- Dropdown Panel -->
    <div x-show="open" 
         style="display: none;"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 scale-95 translate-y-2"
         x-transition:enter-end="opacity-100 scale-100 translate-y-0"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100 scale-100 translate-y-0"
         x-transition:leave-end="opacity-0 scale-95 translate-y-2"
         class="absolute right-0 sm:right-auto sm:left-1/2 sm:-translate-x-1/2 mt-2 w-80 sm:w-96 bg-white rounded-xl shadow-xl border border-slate-200 z-[100] overflow-hidden flex flex-col">
        
        <!-- Header -->
        <div class="px-4 py-3 border-b border-slate-100 flex items-center justify-between bg-white shrink-0">
            <h3 class="font-bold text-slate-800 text-sm">Notifications</h3>
            <button x-show="unreadCount > 0" @click="markAllAsRead" type="button" class="text-xs font-semibold text-primary hover:text-blue-700 hover:underline transition-colors focus:outline-none">
                Mark all as read
            </button>
        </div>

        <!-- Body / List -->
        <div class="overflow-y-auto max-h-[400px] flex-1 bg-white">
            
            <!-- Empty State -->
            <div x-show="notifications.length === 0" style="display: none;" class="py-10 flex flex-col items-center justify-center text-center px-4">
                <div class="w-12 h-12 bg-slate-50 rounded-full flex items-center justify-center mb-3">
                    <span class="material-symbols-outlined text-2xl text-slate-300">notifications_paused</span>
                </div>
                <p class="text-sm font-medium text-slate-600">No notifications yet</p>
                <p class="text-xs text-slate-400 mt-1">When you get updates, they'll show up here.</p>
            </div>

            <!-- Notification Items -->
            <ul x-show="notifications.length > 0" class="divide-y divide-slate-100">
                <template x-for="notification in notifications" :key="notification.id">
                    <li>
                        <button type="button" @click="markAsRead(notification)" 
                                :class="{'bg-slate-50 hover:bg-slate-100': !notification.read_at, 'bg-white hover:bg-slate-50': notification.read_at}"
                                class="w-full text-start px-4 py-3 flex items-start gap-3 transition-colors focus:outline-none focus:bg-slate-50 group relative">
                            
                            <!-- Unread Dot Indicator -->
                            <div class="w-2 h-2 rounded-full bg-blue-500 shrink-0 mt-1.5 transition-opacity duration-300"
                                 :class="{'opacity-100': !notification.read_at, 'opacity-0 scale-0': notification.read_at}"></div>

                            <div class="flex-1 min-w-0">
                                <p :class="{'font-semibold text-slate-800': !notification.read_at, 'font-medium text-slate-600': notification.read_at}" 
                                   class="text-sm leading-tight transition-colors">
                                    <span x-text="notification.data.title || 'New Notification'"></span>
                                </p>
                                
                                <div class="mt-1 flex items-center gap-2 text-[11px] text-slate-400">
                                    <span x-show="notification.data.type" 
                                          class="uppercase tracking-wider font-bold" 
                                          x-text="notification.data.type.replace('_', ' ')"></span>
                                    <span x-show="notification.data.type">•</span>
                                    <span x-text="formatTime(notification.created_at)"></span>
                                </div>
                            </div>
                        </button>
                    </li>
                </template>
            </ul>
        </div>

        <!-- Footer -->
        <div x-show="notifications.length > 0" class="border-t border-slate-100 p-2 bg-slate-50 shrink-0 text-center">
            <a href="#" class="inline-block text-xs font-semibold text-slate-500 hover:text-slate-700 transition-colors py-1">
                View all notifications
            </a>
        </div>
    </div>
</div>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('notificationManager', () => ({
            open: false,
            notifications: [],
            unreadCount: 0,
            isFetching: false,
            
            init() {
                this.fetchNotifications();
                setInterval(() => this.fetchNotifications(), 30000);
            },
            
            get csrfToken() {
                const token = document.querySelector('meta[name="csrf-token"]');
                return token ? token.getAttribute('content') : '';
            },

            get badgeText() {
                return this.unreadCount > 9 ? '9+' : this.unreadCount.toString();
            },

            formatTime(dateString) {
                if (!dateString) return '';
                const date = new Date(dateString);
                const now = new Date();
                const seconds = Math.floor((now - date) / 1000);
                
                if (seconds < 60) return "just now";
                
                let interval = seconds / 31536000;
                if (interval > 1) return Math.floor(interval) + " years ago";
                
                interval = seconds / 2592000;
                if (interval > 1) return Math.floor(interval) + " months ago";
                
                interval = seconds / 86400;
                if (interval > 1) return Math.floor(interval) + " days ago";
                
                interval = seconds / 3600;
                if (interval > 1) return Math.floor(interval) + " hours ago";
                
                interval = seconds / 60;
                if (interval >= 1) return Math.floor(interval) + " mins ago";
                
                return "";
            },

            async fetchNotifications() {
                if (this.isFetching) return;
                this.isFetching = true;
                
                try {
                    const response = await fetch('/api/v1/notifications', {
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                        credentials: 'same-origin'
                    });
                    
                    if (!response.ok) throw new Error('Network response was not ok');
                    
                    const json = await response.json();
                    if (json.success && json.data && Array.isArray(json.data.data)) {
                        this.notifications = json.data.data;
                        this.unreadCount = this.notifications.filter(n => n.read_at === null).length;
                    }
                } catch (error) {
                    console.error('Error fetching notifications:', error);
                } finally {
                    this.isFetching = false;
                }
            },

            async markAsRead(notification) {
                if (!notification.read_at) {
                    // Optimistic update
                    notification.read_at = new Date().toISOString();
                    this.unreadCount = Math.max(0, this.unreadCount - 1);

                    try {
                        await fetch(`/api/v1/notifications/${notification.id}/mark-as-read`, {
                            method: 'PATCH',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': this.csrfToken
                            },
                            credentials: 'same-origin'
                        });
                    } catch (error) {
                        console.error('Error marking as read:', error);
                        // Revert optimistic update on failure
                        notification.read_at = null;
                        this.unreadCount++;
                    }
                }
                
                // Redirect logic
                if (notification.data && notification.data.url) {
                    window.location.href = notification.data.url;
                }
            },

            async markAllAsRead() {
                if (this.unreadCount === 0) return;
                
                // Optimistic update
                const previousUnread = this.unreadCount;
                this.notifications.forEach(n => {
                    if (!n.read_at) n.read_at = new Date().toISOString();
                });
                this.unreadCount = 0;
                
                try {
                    await fetch('/api/v1/notifications/mark-all-as-read', {
                        method: 'PATCH',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': this.csrfToken
                        },
                        credentials: 'same-origin'
                    });
                } catch (error) {
                    console.error('Error marking all as read:', error);
                    // On failure, re-fetch true state
                    this.isFetching = false;
                    this.fetchNotifications();
                }
            }
        }));
    });
</script>
