/**
 * Admin Dashboard JavaScript
 * Bootstrap 5 Compatible
 */

document.addEventListener('DOMContentLoaded', function() {
    
    // ============================================
    // SIDEBAR TOGGLE FUNCTIONALITY
    // ============================================
    
    const sidebarToggle = document.getElementById('sidebarToggle');
    const sidebar = document.getElementById('adminSidebar');
    
    if (sidebarToggle && sidebar) {
        // Toggle sidebar on button click
        sidebarToggle.addEventListener('click', function(e) {
            e.stopPropagation();
            sidebar.classList.toggle('active');
            
            // Add overlay for mobile
            if (window.innerWidth <= 991) {
                toggleSidebarOverlay();
            }
        });
        
        // Close sidebar when clicking outside on mobile
        document.addEventListener('click', function(event) {
            if (window.innerWidth <= 991) {
                if (!sidebar.contains(event.target) && !sidebarToggle.contains(event.target)) {
                    sidebar.classList.remove('active');
                    removeSidebarOverlay();
                }
            }
        });
        
        // Handle window resize
        window.addEventListener('resize', function() {
            if (window.innerWidth > 991) {
                sidebar.classList.remove('active');
                removeSidebarOverlay();
            }
        });
    }
    
    // ============================================
    // SIDEBAR OVERLAY FOR MOBILE
    // ============================================
    
    function toggleSidebarOverlay() {
        let overlay = document.querySelector('.admin-sidebar-overlay');
        
        if (!overlay) {
            overlay = document.createElement('div');
            overlay.className = 'admin-sidebar-overlay';
            document.body.appendChild(overlay);
            
            // Close sidebar when clicking overlay
            overlay.addEventListener('click', function() {
                sidebar.classList.remove('active');
                removeSidebarOverlay();
            });
        }
        
        // Trigger reflow for transition
        setTimeout(() => {
            overlay.classList.add('active');
        }, 10);
    }
    
    function removeSidebarOverlay() {
        const overlay = document.querySelector('.admin-sidebar-overlay');
        if (overlay) {
            overlay.classList.remove('active');
            setTimeout(() => {
                overlay.remove();
            }, 300);
        }
    }
    
    // ============================================
    // REAL-TIME CLOCK UPDATE
    // ============================================
    
    function updateClock() {
        const timeElement = document.getElementById('currentTime');
        if (timeElement) {
            const now = new Date();
            const hours = now.getHours();
            const minutes = now.getMinutes().toString().padStart(2, '0');
            const ampm = hours >= 12 ? 'PM' : 'AM';
            const displayHours = hours % 12 || 12;
            
            timeElement.textContent = `${displayHours}:${minutes} ${ampm}`;
        }
    }
    
    // Update clock immediately and then every minute
    updateClock();
    setInterval(updateClock, 60000); // Update every 60 seconds
    
    // ============================================
    // NAVIGATION ACTIVE STATE
    // ============================================
    
    const navItems = document.querySelectorAll('.nav-item');
    
    navItems.forEach(item => {
        item.addEventListener('click', function(e) {
            // Don't handle if it's the logout button or has a real href
            if (this.classList.contains('btn-logout')) return;
            
            // Remove active class from all items
            navItems.forEach(nav => nav.classList.remove('active'));
            
            // Add active class to clicked item
            this.classList.add('active');
            
            // Close sidebar on mobile after clicking
            if (window.innerWidth <= 991) {
                sidebar.classList.remove('active');
                removeSidebarOverlay();
            }
        });
    });
    
    // ============================================
    // TABLE ROW ACTIONS
    // ============================================
    
    const actionButtons = document.querySelectorAll('.btn-action');
    
    actionButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            e.stopPropagation();
            
            const action = this.classList.contains('btn-action-edit') ? 'edit' :
                          this.classList.contains('btn-action-delete') ? 'delete' :
                          this.classList.contains('btn-action-view') ? 'view' :
                          this.classList.contains('btn-action-archive') ? 'archive' : 'unknown';
            
            console.log(`Action: ${action}`);
            
            // You can add your custom logic here
            // For example: show modal, make API call, etc.
            
            if (action === 'delete') {
                if (confirm('Are you sure you want to delete this item?')) {
                    // Handle delete logic
                    console.log('Item deleted');
                }
            }
        });
    });
    
    // ============================================
    // SEARCH FUNCTIONALITY
    // ============================================
    
    const searchInput = document.querySelector('.search-box .form-control');
    
    if (searchInput) {
        searchInput.addEventListener('input', function(e) {
            const searchTerm = this.value.toLowerCase();
            const tableRows = document.querySelectorAll('.admin-table tbody tr');
            
            tableRows.forEach(row => {
                const text = row.textContent.toLowerCase();
                if (text.includes(searchTerm)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });
    }
    
    // ============================================
    // LOGOUT BUTTON
    // ============================================
    
    const logoutBtn = document.querySelector('.btn-logout');
    
    if (logoutBtn) {
        logoutBtn.addEventListener('click', function(e) {
            e.preventDefault();
            
            if (confirm('Are you sure you want to logout?')) {
                // Add your logout logic here
                console.log('User logged out');
                // window.location.href = '/logout';
            }
        });
    }
    
    // ============================================
    // STAT CARDS ANIMATION
    // ============================================
    
    const statCards = document.querySelectorAll('.stat-card');
    
    // Animate stat cards on page load
    statCards.forEach((card, index) => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(20px)';
        
        setTimeout(() => {
            card.style.transition = 'all 0.5s ease';
            card.style.opacity = '1';
            card.style.transform = 'translateY(0)';
        }, index * 100);
    });
    
    // ============================================
    // TOOLTIP INITIALIZATION (if using Bootstrap tooltips)
    // ============================================
    
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    const tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
    
    // ============================================
    // TABLE SORTING (Optional Enhancement)
    // ============================================
    
    const tableHeaders = document.querySelectorAll('.admin-table thead th');
    
    tableHeaders.forEach((header, index) => {
        if (index < tableHeaders.length - 1) { // Don't add to Actions column
            header.style.cursor = 'pointer';
            header.setAttribute('title', 'Click to sort');
            
            header.addEventListener('click', function() {
                sortTable(index);
            });
        }
    });
    
    function sortTable(columnIndex) {
        const table = document.querySelector('.admin-table');
        const tbody = table.querySelector('tbody');
        const rows = Array.from(tbody.querySelectorAll('tr'));
        
        // Determine sort direction
        const currentHeader = tableHeaders[columnIndex];
        const isAscending = currentHeader.classList.contains('sort-asc');
        
        // Remove sort classes from all headers
        tableHeaders.forEach(h => {
            h.classList.remove('sort-asc', 'sort-desc');
        });
        
        // Sort rows
        rows.sort((a, b) => {
            const aValue = a.cells[columnIndex].textContent.trim();
            const bValue = b.cells[columnIndex].textContent.trim();
            
            if (isAscending) {
                return aValue > bValue ? -1 : 1;
            } else {
                return aValue > bValue ? 1 : -1;
            }
        });
        
        // Update header class
        currentHeader.classList.add(isAscending ? 'sort-desc' : 'sort-asc');
        
        // Reorder rows in DOM
        rows.forEach(row => tbody.appendChild(row));
    }
    
    // ============================================
    // UTILITY FUNCTIONS
    // ============================================
    
    // Format numbers with commas
    window.formatNumber = function(num) {
        return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
    };
    
    // Get current date formatted
    window.getCurrentDate = function() {
        const now = new Date();
        const options = { year: 'numeric', month: 'short', day: 'numeric' };
        return now.toLocaleDateString('id-ID', options);
    };
    
    // Show notification (simple implementation)
    window.showNotification = function(message, type = 'info') {
        // You can replace this with a proper notification library like Toastr
        console.log(`[${type.toUpperCase()}] ${message}`);
        alert(message);
    };
    
    // ============================================
    // KEYBOARD SHORTCUTS
    // ============================================
    
    document.addEventListener('keydown', function(e) {
        // Ctrl/Cmd + K for search focus
        if ((e.ctrlKey || e.metaKey) && e.key === 'k') {
            e.preventDefault();
            if (searchInput) {
                searchInput.focus();
            }
        }
        
        // Escape to close sidebar on mobile
        if (e.key === 'Escape' && window.innerWidth <= 991) {
            sidebar.classList.remove('active');
            removeSidebarOverlay();
        }
    });
    
    // ============================================
    // CONSOLE LOG
    // ============================================
    
    console.log('%c Admin Dashboard Loaded Successfully! ', 'background: #137fec; color: white; padding: 8px; font-weight: bold;');
    console.log('Version: 1.0.0');
    console.log('Framework: Bootstrap 5');
    
    // ============================================
    // MODAL FUNCTIONALITY
    // ============================================
    
    // Get modal element
    const addNewModal = document.getElementById('addNewModal');
    const addNewForm = document.getElementById('addNewForm');
    const saveNewItemBtn = document.getElementById('saveNewItem');
    
    // Set today's date as default
    if (addNewModal) {
        addNewModal.addEventListener('shown.bs.modal', function() {
            const dateInput = document.getElementById('itemDate');
            if (dateInput && !dateInput.value) {
                const today = new Date().toISOString().split('T')[0];
                dateInput.value = today;
            }
        });
        
        // Reset form when modal is closed
        addNewModal.addEventListener('hidden.bs.modal', function() {
            if (addNewForm) {
                addNewForm.reset();
            }
        });
    }
    
    // Save button handler
    if (saveNewItemBtn) {
        saveNewItemBtn.addEventListener('click', function() {
            if (addNewForm && addNewForm.checkValidity()) {
                // Get form values
                const formData = {
                    title: document.getElementById('itemTitle').value,
                    category: document.getElementById('itemCategory').value,
                    date: document.getElementById('itemDate').value,
                    author: document.getElementById('itemAuthor').value,
                    status: document.getElementById('itemStatus').value,
                    description: document.getElementById('itemDescription').value,
                    tags: document.getElementById('itemTags').value
                };
                
                console.log('New Item Data:', formData);
                
                // Here you would typically send data to your backend
                // For now, we'll add it to the table
                addNewItemToTable(formData);
                
                // Show success message
                alert('Item successfully added!');
                
                // Close modal
                const modal = bootstrap.Modal.getInstance(addNewModal);
                modal.hide();
                
                // Reset form
                addNewForm.reset();
            } else {
                // Show validation errors
                addNewForm.classList.add('was-validated');
                alert('Please fill in all required fields!');
            }
        });
    }
    
    // Function to add new item to table
    function addNewItemToTable(data) {
        const tableBody = document.querySelector('.admin-table tbody');
        if (!tableBody) return;
        
        // Category badge colors
        const categoryColors = {
            'blog': 'badge-blue',
            'inquiry': 'badge-purple',
            'project': 'badge-green',
            'service': 'badge-orange'
        };
        
        // Category labels
        const categoryLabels = {
            'blog': 'Blog Post',
            'inquiry': 'Inquiry',
            'project': 'Project',
            'service': 'Service'
        };
        
        // Status classes
        const statusClasses = {
            'published': 'status-published',
            'pending': 'status-pending',
            'progress': 'status-progress',
            'draft': 'status-draft'
        };
        
        // Status labels
        const statusLabels = {
            'published': 'Published',
            'pending': 'Pending',
            'progress': 'In Progress',
            'draft': 'Draft'
        };
        
        // Format date
        const dateObj = new Date(data.date);
        const formattedDate = dateObj.toLocaleDateString('id-ID', { 
            day: 'numeric', 
            month: 'short', 
            year: 'numeric' 
        });
        
        // Create new row
        const newRow = document.createElement('tr');
        newRow.innerHTML = `
            <td class="fw-bold">${data.title}</td>
            <td><span class="badge-custom ${categoryColors[data.category]}">${categoryLabels[data.category]}</span></td>
            <td class="text-muted">${formattedDate}</td>
            <td>
                <div class="d-flex align-items-center gap-2">
                    <div class="user-avatar user-avatar-initials">${getInitials(data.author)}</div>
                    <span>${data.author}</span>
                </div>
            </td>
            <td>
                <div class="status-badge ${statusClasses[data.status]}">
                    <span class="status-dot"></span>
                    <span>${statusLabels[data.status]}</span>
                </div>
            </td>
            <td class="text-end">
                <button class="btn-action btn-action-edit">
                    <span class="material-symbols-outlined">edit</span>
                </button>
                <button class="btn-action btn-action-delete">
                    <span class="material-symbols-outlined">delete</span>
                </button>
            </td>
        `;
        
        // Add row to top of table
        tableBody.insertBefore(newRow, tableBody.firstChild);
        
        // Add animation
        newRow.style.opacity = '0';
        newRow.style.transform = 'translateY(-10px)';
        setTimeout(() => {
            newRow.style.transition = 'all 0.3s ease';
            newRow.style.opacity = '1';
            newRow.style.transform = 'translateY(0)';
        }, 10);
        
        // Re-attach event listeners to new buttons
        attachActionButtonListeners(newRow);
    }
    
    // Get initials from name
    function getInitials(name) {
        return name.split(' ').map(n => n[0]).join('').toUpperCase().slice(0, 2);
    }
    
    // Attach event listeners to action buttons
    function attachActionButtonListeners(row) {
        const editBtn = row.querySelector('.btn-action-edit');
        const deleteBtn = row.querySelector('.btn-action-delete');
        
        if (editBtn) {
            editBtn.addEventListener('click', function(e) {
                e.stopPropagation();
                console.log('Edit clicked');
                // Add edit logic here
            });
        }
        
        if (deleteBtn) {
            deleteBtn.addEventListener('click', function(e) {
                e.stopPropagation();
                if (confirm('Are you sure you want to delete this item?')) {
                    row.remove();
                    console.log('Item deleted');
                }
            });
        }
    }
    
});

// ============================================
// EXPORT FOR MODULE USE (Optional)
// ============================================

if (typeof module !== 'undefined' && module.exports) {
    module.exports = {
        formatNumber: window.formatNumber,
        getCurrentDate: window.getCurrentDate,
        showNotification: window.showNotification
    };
}
