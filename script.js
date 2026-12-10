// Swap any broken image (missing upload or room photo) for a neutral placeholder.
document.addEventListener("error", function (event) {
    const img = event.target;
    if (img.tagName === "IMG" && !img.dataset.fallback) {
        img.dataset.fallback = "1";
        img.src = "images/placeholder.svg";
    }
}, true);

document.addEventListener("DOMContentLoaded", function () {
    // Initialize components
    initMobileMenu();
    initFavoriteHandlers();
    initUtilityFunctions();
    
    console.log("✅ Main script loaded successfully");
});

/**
 * Initialize mobile menu functionality
 */
function initMobileMenu() {
    const mobileBtn = document.getElementById("mobile-menu-button");
    const mobileMenu = document.getElementById("mobile-menu");

    if (!mobileBtn || !mobileMenu) {
        console.warn("Mobile menu elements not found");
        return;
    }

    // Mobile menu toggle with animation
    mobileBtn.addEventListener("click", function (event) {
        event.preventDefault();
        const isHidden = mobileMenu.classList.contains("hidden");
        
        if (isHidden) {
            mobileMenu.classList.remove("hidden");
            mobileMenu.style.maxHeight = mobileMenu.scrollHeight + "px";
            mobileBtn.setAttribute("aria-expanded", "true");
        } else {
            mobileMenu.style.maxHeight = "0";
            setTimeout(() => {
                mobileMenu.classList.add("hidden");
            }, 300);
            mobileBtn.setAttribute("aria-expanded", "false");
        }
        
        // Toggle hamburger icon animation
        const icon = mobileBtn.querySelector("i") || mobileBtn.querySelector(".icon");
        if (icon) {
            icon.style.transform = isHidden ? "rotate(90deg)" : "rotate(0deg)";
        }
    });

    // Close mobile menu when clicking outside
    document.addEventListener("click", function(event) {
        if (!mobileMenu.contains(event.target) && !mobileBtn.contains(event.target)) {
            if (!mobileMenu.classList.contains("hidden")) {
                mobileMenu.style.maxHeight = "0";
                setTimeout(() => {
                    mobileMenu.classList.add("hidden");
                }, 300);
                mobileBtn.setAttribute("aria-expanded", "false");
            }
        }
    });

    // Close mobile menu on escape key
    document.addEventListener("keydown", function(event) {
        if (event.key === "Escape" && !mobileMenu.classList.contains("hidden")) {
            mobileMenu.style.maxHeight = "0";
            setTimeout(() => {
                mobileMenu.classList.add("hidden");
            }, 300);
            mobileBtn.setAttribute("aria-expanded", "false");
        }
    });
}

/**
 * Initialize favorite button handlers
 */
function initFavoriteHandlers() {
    // Favorite button click handler (event delegation)
    document.body.addEventListener("click", function(event) {
        const btn = event.target.closest(".favorite-btn");
        if (!btn) return;

        console.log("Favorite button clicked");
        event.preventDefault();

        // Prevent multiple clicks
        if (btn.disabled || btn.classList.contains("processing")) {
            return;
        }

        handleFavoriteToggle(btn);
    });
}

/**
 * Handle favorite toggle functionality
 * @param {HTMLElement} btn - The favorite button element
 */
async function handleFavoriteToggle(btn) {
    const itemType = btn.getAttribute("data-type");
    const itemId = btn.getAttribute("data-id");

    // Validation
    if (!itemType || !itemId) {
        showNotification("Data tidak lengkap untuk memproses favorit.", "error");
        return;
    }

    // Set loading state
    setButtonLoadingState(btn, true);

    try {
        const response = await fetch("add_favorite.php", {
            method: "POST",
            headers: {
                "Content-Type": "application/x-www-form-urlencoded",
                "X-Requested-With": "XMLHttpRequest"
            },
            body: `type=${encodeURIComponent(itemType)}&item_id=${encodeURIComponent(itemId)}`
        });

        // Check if response is ok
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }

        const contentType = response.headers.get("content-type");
        if (!contentType || !contentType.includes("application/json")) {
            throw new Error("Response bukan format JSON yang valid");
        }

        const data = await response.json();
        console.log("Favorite toggle response:", data);

        // Handle successful response
        if (data.status === "added") {
            updateFavoriteButton(btn, true);
            showNotification(
                data.message || "Item berhasil ditambahkan ke favorit!", 
                "success",
                true // showFavoriteLink
            );
            
            // Trigger custom event for other components
            document.dispatchEvent(new CustomEvent('favoriteAdded', {
                detail: { itemType, itemId, button: btn }
            }));

        } else if (data.status === "removed") {
            updateFavoriteButton(btn, false);
            showNotification(
                data.message || "Item dihapus dari favorit.", 
                "info"
            );
            
            // Trigger custom event for other components
            document.dispatchEvent(new CustomEvent('favoriteRemoved', {
                detail: { itemType, itemId, button: btn }
            }));

        } else if (data.error) {
            throw new Error(data.error);
        } else {
            throw new Error("Response tidak dikenali dari server");
        }

    } catch (error) {
        console.error("Error updating favorite:", error);
        let errorMessage = "Gagal memperbarui status favorit.";
        
        if (error.message.includes("HTTP error")) {
            errorMessage = "Server tidak dapat diakses. Silakan coba lagi.";
        } else if (error.message.includes("JSON")) {
            errorMessage = "Terjadi kesalahan pada server. Silakan coba lagi.";
        }
        
        showNotification(errorMessage, "error");
    } finally {
        // Remove loading state
        setButtonLoadingState(btn, false);
    }
}

/**
 * Set button loading state
 * @param {HTMLElement} btn - The button element
 * @param {boolean} isLoading - Whether button is in loading state
 */
function setButtonLoadingState(btn, isLoading) {
    if (isLoading) {
        btn.classList.add("processing");
        btn.disabled = true;
        
        // Store original content
        btn.dataset.originalContent = btn.innerHTML;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Memproses...';
        btn.style.opacity = "0.7";
    } else {
        btn.classList.remove("processing");
        btn.disabled = false;
        btn.style.opacity = "1";
        
        // Restore original content if available
        if (btn.dataset.originalContent) {
            btn.innerHTML = btn.dataset.originalContent;
            delete btn.dataset.originalContent;
        }
    }
}

/**
 * Update favorite button appearance
 * @param {HTMLElement} btn - The button element
 * @param {boolean} isFavorited - Whether item is favorited
 */
function updateFavoriteButton(btn, isFavorited) {
    if (isFavorited) {
        btn.classList.add("favorited");
        btn.innerHTML = '<i class="fas fa-heart" style="display:none;"></i> Favorited';
        btn.setAttribute("aria-label", "Remove from favorites");
        btn.title = "Klik untuk menghapus dari favorit";
    } else {
        btn.classList.remove("favorited");
        btn.innerHTML = '<i class="far fa-heart" style="display:none;"></i> Add to Favorites';
        btn.setAttribute("aria-label", "Add to favorites");
        btn.title = "Klik untuk menambahkan ke favorit";
    }
}

/**
 * Show notification to user
 * @param {string} message - The message to display
 * @param {string} type - Type of notification (success, error, info, warning)
 * @param {boolean} showFavoriteLink - Whether to show link to favorites page
 */
function showNotification(message, type = "info", showFavoriteLink = false) {
    let container = document.getElementById("notification-container");

    // Create container if it doesn't exist
    if (!container) {
        container = document.createElement("div");
        container.id = "notification-container";
        container.style.cssText = `
            position: fixed;
            bottom: 20px;
            right: 20px;
            z-index: 9999;
            display: flex;
            flex-direction: column-reverse;
            gap: 10px;
            max-width: 350px;
        `;
        document.body.appendChild(container);
    }

    const notification = document.createElement("div");
    notification.className = "notification";
    notification.style.cssText = `
        padding: 15px 20px;
        border-radius: 8px;
        color: #fff;
        font-weight: 500;
        font-size: 14px;
        line-height: 1.4;
        box-shadow: 0 4px 12px rgba(0,0,0,0.3);
        transform: translateX(100%);
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        cursor: pointer;
        position: relative;
        overflow: hidden;
    `;

    // Set color based on notification type
    const colors = {
        success: "#4CAF50",
        error: "#f44336", 
        info: "#2196F3",
        warning: "#FF9800"
    };
    notification.style.backgroundColor = colors[type] || colors.info;

    // Add message
    const messageElement = document.createElement("div");
    messageElement.textContent = message;
    notification.appendChild(messageElement);

    // Add favorite link if requested
    if (showFavoriteLink && type === "success") {
        const link = document.createElement("a");
        link.href = "favorites.php";
        link.textContent = "Lihat Favorit Saya";
        link.style.cssText = `
            display: inline-block;
            margin-top: 8px;
            font-size: 13px;
            color: rgba(255,255,255,0.9);
            text-decoration: underline;
            transition: color 0.2s ease;
        `;
        link.addEventListener("mouseenter", () => {
            link.style.color = "#fff";
        });
        link.addEventListener("mouseleave", () => {
            link.style.color = "rgba(255,255,255,0.9)";
        });
        notification.appendChild(link);
    }

    // Add close button
    const closeBtn = document.createElement("button");
    closeBtn.innerHTML = "&times;";
    closeBtn.style.cssText = `
        position: absolute;
        top: 8px;
        right: 12px;
        background: none;
        border: none;
        color: rgba(255,255,255,0.7);
        font-size: 18px;
        cursor: pointer;
        padding: 0;
        line-height: 1;
        transition: color 0.2s ease;
    `;
    closeBtn.addEventListener("click", (e) => {
        e.stopPropagation();
        removeNotification(notification);
    });
    closeBtn.addEventListener("mouseenter", () => {
        closeBtn.style.color = "#fff";
    });
    closeBtn.addEventListener("mouseleave", () => {
        closeBtn.style.color = "rgba(255,255,255,0.7)";
    });
    notification.appendChild(closeBtn);

    // Add click to dismiss
    notification.addEventListener("click", () => {
        removeNotification(notification);
    });

    // Add to container
    container.appendChild(notification);

    // Animate in
    requestAnimationFrame(() => {
        notification.style.transform = "translateX(0)";
    });

    // Auto remove after delay
    const autoRemoveDelay = type === "error" ? 6000 : 4000;
    setTimeout(() => {
        if (notification.parentNode) {
            removeNotification(notification);
        }
    }, autoRemoveDelay);
}

/**
 * Remove notification with animation
 * @param {HTMLElement} notification - The notification element to remove
 */
function removeNotification(notification) {
    notification.style.transform = "translateX(100%)";
    notification.style.opacity = "0";
    setTimeout(() => {
        if (notification.parentNode) {
            notification.remove();
        }
    }, 300);
}

/**
 * Initialize utility functions and event listeners
 */
function initUtilityFunctions() {
    // Smooth scroll for anchor links
    document.addEventListener("click", function(event) {
        const link = event.target.closest('a[href^="#"]');
        if (link && link.getAttribute("href") !== "#") {
            event.preventDefault();
            const targetId = link.getAttribute("href").substring(1);
            const targetElement = document.getElementById(targetId);
            
            if (targetElement) {
                targetElement.scrollIntoView({
                    behavior: "smooth",
                    block: "start"
                });
            }
        }
    });

    // Add loading states for forms
    document.addEventListener("submit", function(event) {
        const form = event.target;
        const submitBtn = form.querySelector('button[type="submit"], input[type="submit"]');
        
        if (submitBtn && !submitBtn.disabled) {
            submitBtn.disabled = true;
            const originalText = submitBtn.textContent || submitBtn.value;
            
            if (submitBtn.tagName === "BUTTON") {
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Memproses...';
            } else {
                submitBtn.value = "Memproses...";
            }
            
            // Re-enable after 5 seconds as fallback
            setTimeout(() => {
                submitBtn.disabled = false;
                if (submitBtn.tagName === "BUTTON") {
                    submitBtn.textContent = originalText;
                } else {
                    submitBtn.value = originalText;
                }
            }, 5000);
        }
    });

    // Add image lazy loading fallback
    const images = document.querySelectorAll("img[data-src]");
    if (images.length > 0 && "IntersectionObserver" in window) {
        const imageObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const img = entry.target;
                    img.src = img.dataset.src;
                    img.removeAttribute("data-src");
                    observer.unobserve(img);
                }
            });
        });

        images.forEach(img => imageObserver.observe(img));
    }

    // Add error handling for images
    document.addEventListener("error", function(event) {
        if (event.target.tagName === "IMG") {
            const img = event.target;
            if (!img.classList.contains("error-handled")) {
                img.classList.add("error-handled");
                img.src = "https://via.placeholder.com/300x200?text=Image+Not+Found";
                img.alt = "Image not available";
            }
        }
    }, true);
}

// Export functions for external use
window.HotelApp = {
    showNotification,
    updateFavoriteButton,
    setButtonLoadingState
};