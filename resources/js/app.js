import "./bootstrap";
import Alpine from "alpinejs";

window.Alpine = Alpine;

// === REGISTRASI sidebarState LANGSUNG DI SINI ===
Alpine.data("sidebarState", () => ({
    // === SIDEBAR ===
    sidebarOpen:
        window.innerWidth > 1024
            ? JSON.parse(localStorage.getItem("sidebarOpen") ?? "true")
            : false,

    // === THEME (dark / light) ===
    isDark: localStorage.getItem("theme")
        ? localStorage.getItem("theme") === "dark"
        : window.matchMedia("(prefers-color-scheme: dark)").matches,

    // === MOBILE MENU BUTTON VISIBILITY ===
    showMobileMenuButton: true,
    lastScrollY: 0,

    init() {
        this.applyTheme();
        this.lastScrollY = window.scrollY || window.pageYOffset || 0;
        this.$watch("sidebarOpen", (value) => {
            const isMobile = window.innerWidth < 1024; // < md
            document.body.classList.toggle(
                "overflow-hidden",
                value && isMobile
            );
        });
    },

    handleScroll() {
        const current = window.scrollY || window.pageYOffset || 0;

        // kalau desktop, tombol mobile selalu disembunyikan
        if (window.innerWidth > 1024) {
            this.showMobileMenuButton = false;
            this.lastScrollY = current;
            return;
        }

        // scroll ke bawah → sembunyikan
        if (current > this.lastScrollY) {
            this.showMobileMenuButton = false;
        }
        // scroll ke atas → tampilkan
        else if (current < this.lastScrollY) {
            this.showMobileMenuButton = true;
        }

        this.lastScrollY = current;

        // optional: debug
        // console.log("scroll", current, this.showMobileMenuButton);
    },

    toggleSidebar() {
        this.sidebarOpen = !this.sidebarOpen;
        // localStorage.setItem("sidebarOpen", JSON.stringify(this.sidebarOpen));
        if (window.innerWidth > 1024) {
            localStorage.setItem(
                "sidebarOpen",
                JSON.stringify(this.sidebarOpen)
            );
        }
    },

    toggleTheme() {
        this.isDark = !this.isDark;
        localStorage.setItem("theme", this.isDark ? "dark" : "light");
        this.applyTheme();
    },

    applyTheme() {
        if (this.isDark) {
            document.documentElement.classList.add("dark");
        } else {
            document.documentElement.classList.remove("dark");
        }
    },
}));

Alpine.start();
