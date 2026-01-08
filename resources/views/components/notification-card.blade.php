{{-- Notification Card Component --}}
<div id="notification-overlay" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden flex items-center justify-center">
    <div id="notification-card" class="bg-white rounded-lg shadow-xl max-w-md w-full mx-4 transform scale-95 transition-all duration-300">
        {{-- Header --}}
        <div id="notification-header" class="px-6 py-4 border-b border-gray-200">
            <div class="flex items-center">
                <div id="notification-icon" class="flex-shrink-0 mr-3">
                    {{-- Icon will be set by JavaScript --}}
                </div>
                <h3 id="notification-title" class="text-lg font-semibold text-gray-900">
                    {{-- Title will be set by JavaScript --}}
                </h3>
            </div>
        </div>
        
        {{-- Body --}}
        <div class="px-6 py-4">
            <p id="notification-message" class="text-gray-600">
                {{-- Message will be set by JavaScript --}}
            </p>
            
            {{-- Additional content for complex notifications --}}
            <div id="notification-content" class="mt-4 hidden">
                {{-- Additional content will be set by JavaScript --}}
            </div>
        </div>
        
        {{-- Footer --}}
        <div class="px-6 py-4 bg-gray-50 border-t border-gray-200 flex justify-end space-x-3">
            <button id="notification-cancel" class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 hidden">
                Batal
            </button>
            <button id="notification-confirm" class="px-4 py-2 text-sm font-medium text-white bg-blue-600 border border-transparent rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                OK
            </button>
        </div>
    </div>
</div>

<script>
// Global notification system
window.NotificationCard = {
    show: function(options) {
        const overlay = document.getElementById('notification-overlay');
        const card = document.getElementById('notification-card');
        const icon = document.getElementById('notification-icon');
        const title = document.getElementById('notification-title');
        const message = document.getElementById('notification-message');
        const content = document.getElementById('notification-content');
        const cancelBtn = document.getElementById('notification-cancel');
        const confirmBtn = document.getElementById('notification-confirm');
        
        // Set default options
        const config = {
            type: 'info', // success, error, warning, info, confirm
            theme: 'default', // kasir, admin, delete, default
            title: 'Notifikasi',
            message: '',
            content: '',
            showCancel: false,
            confirmText: 'OK',
            cancelText: 'Batal',
            onConfirm: null,
            onCancel: null,
            autoClose: false,
            autoCloseDelay: 3000
        };
        
        // Merge options
        Object.assign(config, options);
        
        // Set icon and colors based on type and theme
        const getIconAndColors = (type, theme) => {
            const baseIcons = {
                success: 'fas fa-check',
                error: 'fas fa-times',
                warning: 'fas fa-exclamation-triangle',
                info: 'fas fa-info',
                confirm: 'fas fa-question'
            };
            
            const themeColors = {
                kasir: {
                    confirm: {
                        iconBg: 'bg-green-100',
                        iconColor: 'text-green-600',
                        buttonBg: 'bg-green-600 hover:bg-green-700 focus:ring-green-500'
                    }
                },
                admin: {
                    confirm: {
                        iconBg: 'bg-blue-100',
                        iconColor: 'text-blue-600',
                        buttonBg: 'bg-blue-600 hover:bg-blue-700 focus:ring-blue-500'
                    }
                },
                delete: {
                    confirm: {
                        iconBg: 'bg-red-100',
                        iconColor: 'text-red-600',
                        buttonBg: 'bg-red-600 hover:bg-red-700 focus:ring-red-500'
                    }
                },
                default: {
                    success: {
                        iconBg: 'bg-green-100',
                        iconColor: 'text-green-600',
                        buttonBg: 'bg-green-600 hover:bg-green-700 focus:ring-green-500'
                    },
                    error: {
                        iconBg: 'bg-red-100',
                        iconColor: 'text-red-600',
                        buttonBg: 'bg-red-600 hover:bg-red-700 focus:ring-red-500'
                    },
                    warning: {
                        iconBg: 'bg-yellow-100',
                        iconColor: 'text-yellow-600',
                        buttonBg: 'bg-yellow-600 hover:bg-yellow-700 focus:ring-yellow-500'
                    },
                    info: {
                        iconBg: 'bg-blue-100',
                        iconColor: 'text-blue-600',
                        buttonBg: 'bg-blue-600 hover:bg-blue-700 focus:ring-blue-500'
                    },
                    confirm: {
                        iconBg: 'bg-orange-100',
                        iconColor: 'text-orange-600',
                        buttonBg: 'bg-orange-600 hover:bg-orange-700 focus:ring-orange-500'
                    }
                }
            };
            
            // Get colors from theme or fallback to default
            const colors = themeColors[theme]?.[type] || themeColors.default[type] || themeColors.default.info;
            
            return {
                icon: baseIcons[type] || baseIcons.info,
                ...colors
            };
        };
        
        const iconConfig = getIconAndColors(config.type, config.theme);
        
        // Set icon
        icon.innerHTML = `<div class="w-8 h-8 ${iconConfig.iconBg} rounded-full flex items-center justify-center"><i class="${iconConfig.icon} ${iconConfig.iconColor}"></i></div>`;
        
        // Set content
        title.textContent = config.title;
        message.textContent = config.message;
        
        // Set additional content if provided
        if (config.content) {
            content.innerHTML = config.content;
            content.classList.remove('hidden');
        } else {
            content.classList.add('hidden');
        }
        
        // Configure buttons
        confirmBtn.textContent = config.confirmText;
        cancelBtn.textContent = config.cancelText;
        
        if (config.showCancel) {
            cancelBtn.classList.remove('hidden');
        } else {
            cancelBtn.classList.add('hidden');
        }
        
        // Set button colors
        confirmBtn.className = confirmBtn.className.replace(/bg-\w+-\d+|hover:bg-\w+-\d+|focus:ring-\w+-\d+/g, '');
        confirmBtn.className += ' ' + iconConfig.buttonBg;
        
        // Event handlers
        const handleConfirm = () => {
            if (config.onConfirm) {
                config.onConfirm();
            }
            this.hide();
        };
        
        const handleCancel = () => {
            if (config.onCancel) {
                config.onCancel();
            }
            this.hide();
        };
        
        // Remove existing event listeners
        confirmBtn.replaceWith(confirmBtn.cloneNode(true));
        cancelBtn.replaceWith(cancelBtn.cloneNode(true));
        
        // Get new references after cloning
        const newConfirmBtn = document.getElementById('notification-confirm');
        const newCancelBtn = document.getElementById('notification-cancel');
        
        // Add event listeners
        newConfirmBtn.addEventListener('click', handleConfirm);
        newCancelBtn.addEventListener('click', handleCancel);
        
        // Show notification
        overlay.classList.remove('hidden');
        setTimeout(() => {
            card.classList.remove('scale-95');
            card.classList.add('scale-100');
        }, 10);
        
        // Auto close if specified
        if (config.autoClose) {
            setTimeout(() => {
                this.hide();
            }, config.autoCloseDelay);
        }
        
        // Close on overlay click
        overlay.addEventListener('click', (e) => {
            if (e.target === overlay) {
                this.hide();
            }
        });
        
        // Close on Escape key
        const handleEscape = (e) => {
            if (e.key === 'Escape') {
                this.hide();
                document.removeEventListener('keydown', handleEscape);
            }
        };
        document.addEventListener('keydown', handleEscape);
    },
    
    hide: function() {
        const overlay = document.getElementById('notification-overlay');
        const card = document.getElementById('notification-card');
        
        card.classList.remove('scale-100');
        card.classList.add('scale-95');
        
        setTimeout(() => {
            overlay.classList.add('hidden');
        }, 300);
    },
    
    // Shorthand methods
    success: function(message, options = {}) {
        this.show({
            type: 'success',
            title: 'Berhasil',
            message: message,
            autoClose: true,
            ...options
        });
    },
    
    error: function(message, options = {}) {
        this.show({
            type: 'error',
            title: 'Error',
            message: message,
            ...options
        });
    },
    
    warning: function(message, options = {}) {
        this.show({
            type: 'warning',
            title: 'Peringatan',
            message: message,
            ...options
        });
    },
    
    info: function(message, options = {}) {
        this.show({
            type: 'info',
            title: 'Informasi',
            message: message,
            ...options
        });
    },
    
    confirm: function(message, onConfirm, options = {}) {
        this.show({
            type: 'confirm',
            title: 'Konfirmasi',
            message: message,
            showCancel: true,
            confirmText: 'Ya',
            cancelText: 'Tidak',
            onConfirm: onConfirm,
            ...options
        });
    },
    
    // Theme-specific confirm methods
    confirmKasir: function(message, onConfirm, options = {}) {
        this.show({
            type: 'confirm',
            theme: 'kasir',
            title: 'Konfirmasi',
            message: message,
            showCancel: true,
            confirmText: 'Ya',
            cancelText: 'Tidak',
            onConfirm: onConfirm,
            ...options
        });
    },
    
    confirmAdmin: function(message, onConfirm, options = {}) {
        this.show({
            type: 'confirm',
            theme: 'admin',
            title: 'Konfirmasi',
            message: message,
            showCancel: true,
            confirmText: 'Ya',
            cancelText: 'Tidak',
            onConfirm: onConfirm,
            ...options
        });
    },
    
    confirmDelete: function(message, onConfirm, options = {}) {
        this.show({
            type: 'confirm',
            theme: 'delete',
            title: 'Konfirmasi Hapus',
            message: message,
            showCancel: true,
            confirmText: 'Ya, Hapus',
            cancelText: 'Batal',
            onConfirm: onConfirm,
            ...options
        });
    }
};
</script>