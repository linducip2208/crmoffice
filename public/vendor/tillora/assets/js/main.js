/*
 * ============================================================================
 *  TILLORA — POS & Retail Management Admin Dashboard
 *  File:     assets/js/main.js
 *  Purpose:  The single shared script for every page in the template.
 *  Version:  1.0.0
 *  Requires: Bootstrap 5.3 bundle (loaded before this file).
 *            Chart.js 4 (only on pages that draw charts — optional here).
 *
 *  This script is loaded by all 58 pages. Every feature checks that its
 *  markup exists before it starts, so unused features simply stay idle.
 *
 *  IMPORTANT: every sale, payment, refund and stock change in this file is
 *  a front-end simulation using fictional data. Nothing is sent anywhere and
 *  no real payment details are ever collected.
 * ============================================================================
 *
 *  TABLE OF CONTENTS
 *  ----------------------------------------------------------------------------
 *   01. File header and configuration
 *   02. Shared DOM helpers
 *   03. Theme management
 *   04. Navigation interactions
 *   05. Global search and notifications
 *   06. Table utilities
 *   07. Product catalog functionality
 *   08. POS cart state and calculations
 *   09. Checkout and payment simulation
 *   10. Receipt preview and printing
 *   11. Inventory actions
 *   12. Forms and validation
 *   13. Charts
 *   14. CSV export
 *   15. Modal and toast helpers
 *   16. Page-specific initialization
 *   17. Application startup
 * ============================================================================
 */

(function () {
    "use strict";


    /* ========================================================================
       01. FILE HEADER AND CONFIGURATION
       Demo data lives here so the POS works without a backend. Replace these
       arrays with API responses when wiring the template to a real system.
       ======================================================================== */

    const CONFIG = {
        storagePrefix: "tillora.",
        currency: "USD",
        locale: "en-US",
        defaultTaxRate: 8.5,
        receiptFooter: "Thank you for shopping with Tillora!",
        demoGiftCards: {
            "GC-1000-2026": 50,
            "GC-2500-2026": 25,
            "GC-9999-2026": 200
        },
        demoCoupons: {
            SAVE10: { type: "percent", value: 10, label: "10% off storewide" },
            WELCOME5: { type: "fixed", value: 5, label: "$5 welcome offer" },
            VIP15: { type: "percent", value: 15, label: "VIP 15% off" }
        },
        demoPin: "1234"
    };

    const CATALOG = [
        { id: "P1001", name: "Aurora Wireless Headphones", sku: "ELC-AWH-001", barcode: "008901234537", category: "electronics", price: 129.00, cost: 74.00, stock: 42, reorder: 10, image: "headphones" },
        { id: "P1002", name: "Nova X5 Smartphone 128GB", sku: "ELC-NX5-128", barcode: "008901234574", category: "electronics", price: 549.00, cost: 402.00, stock: 9, reorder: 8, image: "phone" },
        { id: "P1003", name: "Pulse Fit Smartwatch", sku: "ELC-PFS-002", barcode: "008901234611", category: "electronics", price: 189.00, cost: 112.00, stock: 0, reorder: 6, image: "watch" },
        { id: "P1004", name: "Echo Mini Bluetooth Speaker", sku: "ELC-EMS-003", barcode: "008901234648", category: "electronics", price: 59.00, cost: 31.00, stock: 64, reorder: 15, image: "speaker" },
        { id: "P1005", name: "Vertex 14\" Ultrabook", sku: "ELC-VTX-014", barcode: "008901234685", category: "electronics", price: 1149.00, cost: 880.00, stock: 6, reorder: 4, image: "laptop" },
        { id: "P1006", name: "Keyline Mechanical Keyboard", sku: "ELC-KMK-004", barcode: "008901234722", category: "electronics", price: 89.00, cost: 48.00, stock: 27, reorder: 8, image: "keyboard" },
        { id: "P1007", name: "VoltGo 65W USB-C Charger", sku: "ELC-VGC-065", barcode: "008901234759", category: "electronics", price: 39.00, cost: 17.00, stock: 118, reorder: 25, image: "charger" },
        { id: "P1008", name: "Essential Organic Tee", sku: "FSH-EOT-101", barcode: "008901234796", category: "fashion", price: 24.00, cost: 9.50, stock: 156, reorder: 30, image: "tshirt" },
        { id: "P1009", name: "Stride Runner Sneakers", sku: "FSH-SRS-102", barcode: "008901234833", category: "fashion", price: 98.00, cost: 52.00, stock: 11, reorder: 12, image: "sneaker" },
        { id: "P1010", name: "Harbor Quilted Jacket", sku: "FSH-HQJ-103", barcode: "008901234870", category: "fashion", price: 149.00, cost: 78.00, stock: 22, reorder: 6, image: "jacket" },
        { id: "P1011", name: "Coastline Baseball Cap", sku: "FSH-CBC-104", barcode: "008901234907", category: "fashion", price: 22.00, cost: 8.00, stock: 4, reorder: 10, image: "cap" },
        { id: "P1012", name: "Highland Roast Coffee 1kg", sku: "GRC-HRC-201", barcode: "008901234944", category: "grocery", price: 18.50, cost: 9.20, stock: 85, reorder: 20, image: "coffee" },
        { id: "P1013", name: "Spring Valley Water 6-Pack", sku: "GRC-SVW-202", barcode: "008901234981", category: "grocery", price: 5.99, cost: 2.40, stock: 240, reorder: 60, image: "bottle" },
        { id: "P1014", name: "Golden Oat Crunch Cereal", sku: "GRC-GOC-203", barcode: "008901235018", category: "grocery", price: 6.49, cost: 2.90, stock: 18, reorder: 24, image: "cereal" },
        { id: "P1015", name: "Wildflower Raw Honey 500g", sku: "GRC-WRH-204", barcode: "008901235055", category: "grocery", price: 12.90, cost: 6.10, stock: 37, reorder: 12, image: "honey" },
        { id: "P1016", name: "Velvet Matte Lipstick", sku: "CSM-VML-301", barcode: "008901235092", category: "cosmetics", price: 21.00, cost: 7.80, stock: 58, reorder: 15, image: "lipstick" },
        { id: "P1017", name: "Noir Eau de Parfum 50ml", sku: "CSM-NEP-302", barcode: "008901235129", category: "cosmetics", price: 79.00, cost: 33.00, stock: 3, reorder: 8, image: "perfume" },
        { id: "P1018", name: "HydraGlow Night Cream", sku: "CSM-HNC-303", barcode: "008901235166", category: "cosmetics", price: 34.00, cost: 13.00, stock: 41, reorder: 10, image: "cream" },
        { id: "P1019", name: "Stoneware Coffee Mug", sku: "HOM-SCM-401", barcode: "008901235203", category: "home", price: 14.00, cost: 5.20, stock: 96, reorder: 20, image: "mug" },
        { id: "P1020", name: "Arc Table Lamp", sku: "HOM-ATL-402", barcode: "008901235240", category: "home", price: 64.00, cost: 31.00, stock: 19, reorder: 6, image: "lamp" },
        { id: "P1021", name: "Cedar & Sage Soy Candle", sku: "HOM-CSC-403", barcode: "008901235277", category: "home", price: 19.50, cost: 6.40, stock: 0, reorder: 12, image: "candle" },
        { id: "P1022", name: "Linen Throw Cushion", sku: "HOM-LTC-404", barcode: "008901235314", category: "home", price: 29.00, cost: 11.50, stock: 33, reorder: 10, image: "cushion" },
        { id: "P1023", name: "Mini Monstera Plant", sku: "HOM-MMP-405", barcode: "008901235351", category: "home", price: 26.00, cost: 12.00, stock: 12, reorder: 8, image: "plant" },
        { id: "P1024", name: "Transit Daypack 22L", sku: "ACC-TDP-501", barcode: "008901235388", category: "accessories", price: 72.00, cost: 34.00, stock: 28, reorder: 8, image: "backpack" },
        { id: "P1025", name: "Solstice Polarized Sunglasses", sku: "ACC-SPS-502", barcode: "008901235425", category: "accessories", price: 118.00, cost: 46.00, stock: 7, reorder: 8, image: "sunglasses" },
        { id: "P1026", name: "Fold Leather Wallet", sku: "ACC-FLW-503", barcode: "008901235462", category: "accessories", price: 45.00, cost: 18.00, stock: 51, reorder: 12, image: "wallet" },
    ];

    const POS_CUSTOMERS = [
        { id: "C2001", name: "Olivia Bennett", tier: "Gold", points: 4820, phone: "(555) 010-2231" },
        { id: "C2002", name: "Marcus Hale", tier: "Silver", points: 1960, phone: "(555) 010-4410" },
        { id: "C2003", name: "Sofia Alvarez", tier: "Platinum", points: 9240, phone: "(555) 010-7782" },
        { id: "C2004", name: "Ethan Clarke", tier: "Bronze", points: 310, phone: "(555) 010-3392" },
        { id: "C2005", name: "Amara Nwosu", tier: "Gold", points: 5130, phone: "(555) 010-9024" },
        { id: "C2006", name: "Liam Foster", tier: "Silver", points: 2280, phone: "(555) 010-6618" },
        { id: "C2007", name: "Hannah Kim", tier: "Bronze", points: 640, phone: "(555) 010-1175" },
        { id: "C2008", name: "Noah Patel", tier: "Gold", points: 4410, phone: "(555) 010-5540" },
        { id: "C2009", name: "Chloe Martin", tier: "Silver", points: 1720, phone: "(555) 010-8806" },
        { id: "C2010", name: "Gabriel Santos", tier: "Bronze", points: 180, phone: "(555) 010-2950" },
        { id: "C2011", name: "Isabella Rossi", tier: "Platinum", points: 11870, phone: "(555) 010-3368" },
        { id: "C2012", name: "Jacob Turner", tier: "Silver", points: 2045, phone: "(555) 010-7193" },
    ];

    const STORES = [
        { id: "S01", name: "Downtown Flagship", address: "128 Harbor Street, Port Ellison" },
        { id: "S02", name: "Westfield Mall", address: "Unit 214, Westfield Mall, Port Ellison" },
        { id: "S03", name: "Riverside Market", address: "9 Riverside Walk, Ashford Bay" },
        { id: "S04", name: "Airport Kiosk", address: "Terminal 2, Gate B, Ashford Bay Airport" },
    ];

    const PAGE_INDEX = [
        { title: "Retail dashboard", url: "index.html", section: "Dashboard · Today's sales, orders and alerts", icon: "bi-speedometer2" },
        { title: "Sales overview", url: "sales-overview.html", section: "Dashboard · Revenue, channels and basket size", icon: "bi-graph-up-arrow" },
        { title: "Store performance", url: "store-performance.html", section: "Dashboard · Branch targets and comparisons", icon: "bi-shop" },
        { title: "Business overview", url: "business-overview.html", section: "Dashboard · Executive KPIs and outlook", icon: "bi-briefcase" },
        { title: "Checkout terminal", url: "pos.html", section: "POS · Sell, scan and take payment", icon: "bi-upc-scan" },
        { title: "Product lookup", url: "pos-product-search.html", section: "POS · Find items by name or barcode", icon: "bi-search" },
        { title: "Cart & order", url: "pos-cart.html", section: "POS · Review and edit the active order", icon: "bi-cart3" },
        { title: "Payment", url: "pos-payment.html", section: "POS · Tender and checkout summary", icon: "bi-credit-card-2-front" },
        { title: "Receipt", url: "pos-receipt.html", section: "POS · Preview and print receipts", icon: "bi-receipt-cutoff" },
        { title: "Refunds & returns", url: "pos-refunds.html", section: "POS · Process returns at the till", icon: "bi-arrow-return-left" },
        { title: "Held orders", url: "pos-hold-orders.html", section: "POS · Suspended and parked sales", icon: "bi-pause-circle" },
        { title: "Transactions", url: "sales-list.html", section: "Sales · All sales across stores", icon: "bi-list-ul" },
        { title: "Sale details", url: "sale-details.html", section: "Sales · A single transaction", icon: "bi-file-earmark-text" },
        { title: "New sales order", url: "sales-create.html", section: "Sales · Create a manual order", icon: "bi-plus-square" },
        { title: "Returns", url: "sales-returns.html", section: "Sales · Return requests and RMAs", icon: "bi-arrow-counterclockwise" },
        { title: "Invoices", url: "sales-invoices.html", section: "Sales · B2B and account invoices", icon: "bi-file-earmark-ruled" },
        { title: "Payments", url: "sales-payments.html", section: "Sales · Settlements and statuses", icon: "bi-wallet2" },
        { title: "All products", url: "products-list.html", section: "Catalog · Catalog with stock and pricing", icon: "bi-box-seam" },
        { title: "Product details", url: "product-details.html", section: "Catalog · Single product view", icon: "bi-card-text" },
        { title: "Add product", url: "product-create.html", section: "Catalog · Create a new catalog item", icon: "bi-plus-circle" },
        { title: "Categories", url: "product-categories.html", section: "Catalog · Organise departments", icon: "bi-tags" },
        { title: "Variants", url: "product-variants.html", section: "Catalog · Sizes, colours and options", icon: "bi-palette" },
        { title: "Pricing", url: "product-pricing.html", section: "Catalog · Price lists and margins", icon: "bi-currency-dollar" },
        { title: "Inventory overview", url: "inventory-overview.html", section: "Catalog · Value, health and turnover", icon: "bi-boxes" },
        { title: "Stock levels", url: "stock-levels.html", section: "Catalog · On-hand quantity by store", icon: "bi-bar-chart-steps" },
        { title: "Adjustments", url: "stock-adjustments.html", section: "Catalog · Counts, damages and corrections", icon: "bi-sliders" },
        { title: "Transfers", url: "stock-transfers.html", section: "Catalog · Move stock between stores", icon: "bi-arrow-left-right" },
        { title: "Low-stock alerts", url: "low-stock-alerts.html", section: "Catalog · Items to reorder now", icon: "bi-exclamation-triangle" },
        { title: "Movement history", url: "inventory-history.html", section: "Catalog · Every stock movement", icon: "bi-clock-history" },
        { title: "Purchase orders", url: "purchase-orders.html", section: "Purchasing · Open and received POs", icon: "bi-clipboard-check" },
        { title: "PO details", url: "purchase-order-details.html", section: "Purchasing · Lines, receiving and payment", icon: "bi-clipboard-data" },
        { title: "Create PO", url: "purchase-create.html", section: "Purchasing · Order stock from suppliers", icon: "bi-clipboard-plus" },
        { title: "Supplier directory", url: "suppliers-list.html", section: "Purchasing · Vendors and terms", icon: "bi-buildings" },
        { title: "Supplier profile", url: "supplier-details.html", section: "Purchasing · History and performance", icon: "bi-building" },
        { title: "Customers", url: "customers-list.html", section: "People · Directory and lifetime value", icon: "bi-person-lines-fill" },
        { title: "Customer profile", url: "customer-details.html", section: "People · History and loyalty", icon: "bi-person-badge" },
        { title: "Add customer", url: "customer-create.html", section: "People · Register a new customer", icon: "bi-person-plus" },
        { title: "Loyalty program", url: "loyalty-program.html", section: "People · Tiers, points and rewards", icon: "bi-gem" },
        { title: "Customer groups", url: "customer-groups.html", section: "People · Segments and audiences", icon: "bi-diagram-3" },
        { title: "Employees", url: "employees-list.html", section: "People · Staff directory", icon: "bi-person-workspace" },
        { title: "Employee profile", url: "employee-details.html", section: "People · Activity and performance", icon: "bi-person-vcard" },
        { title: "Registers", url: "registers-list.html", section: "People · POS terminals and drawers", icon: "bi-pc-display" },
        { title: "Cash management", url: "cash-management.html", section: "People · Drawer counts and movements", icon: "bi-cash-stack" },
        { title: "Shifts", url: "shift-management.html", section: "People · Rotas and register closing", icon: "bi-calendar-week" },
        { title: "Reports overview", url: "reports-overview.html", section: "Reports · All reports at a glance", icon: "bi-pie-chart" },
        { title: "Sales reports", url: "sales-reports.html", section: "Reports · Daily, monthly and by channel", icon: "bi-graph-up" },
        { title: "Product performance", url: "product-performance.html", section: "Reports · Best sellers and slow movers", icon: "bi-trophy" },
        { title: "Inventory reports", url: "inventory-reports.html", section: "Reports · Valuation and turnover", icon: "bi-clipboard-pulse" },
        { title: "Profit & margins", url: "profit-margins.html", section: "Reports · Gross profit analysis", icon: "bi-percent" },
        { title: "Discounts", url: "discounts.html", section: "Marketing · Automatic discount rules", icon: "bi-percent" },
        { title: "Coupons", url: "coupons.html", section: "Marketing · Codes and redemptions", icon: "bi-ticket-perforated" },
        { title: "Campaigns", url: "promotions.html", section: "Marketing · Seasonal promotions", icon: "bi-megaphone" },
        { title: "Stores & branches", url: "stores-list.html", section: "Admin · Locations and hours", icon: "bi-shop-window" },
        { title: "Users & roles", url: "users-roles.html", section: "Admin · Access and permissions", icon: "bi-shield-lock" },
        { title: "General settings", url: "settings-general.html", section: "Admin · Business, tax and receipts", icon: "bi-sliders2" },
        { title: "Appearance", url: "settings-appearance.html", section: "Admin · Theme and layout", icon: "bi-palette2" },
        { title: "My profile", url: "profile.html", section: "Admin · Account and preferences", icon: "bi-person-circle" },
        { title: "Sign-in screen", url: "login.html", section: "Admin · Authentication page", icon: "bi-box-arrow-in-right" },
    ];


    /* ========================================================================
       02. SHARED DOM HELPERS
       ======================================================================== */

    /**
     * Shorthand for querySelector.
     * @param {string} selector CSS selector.
     * @param {ParentNode} [scope=document] Element to search inside.
     * @returns {Element|null}
     */
    const $ = (selector, scope = document) => scope.querySelector(selector);

    /**
     * querySelectorAll returned as a real array.
     * @param {string} selector CSS selector.
     * @param {ParentNode} [scope=document] Element to search inside.
     * @returns {Element[]}
     */
    const $$ = (selector, scope = document) => Array.from(scope.querySelectorAll(selector));

    /**
     * Delegated event listener — handles elements added after page load.
     * @param {string} eventName Event type, e.g. "click".
     * @param {string} selector Selector the event target must match.
     * @param {Function} handler Called with (event, matchedElement).
     */
    function delegate(eventName, selector, handler) {
        document.addEventListener(eventName, (event) => {
            const match = event.target.closest(selector);
            if (match) {
                handler(event, match);
            }
        });
    }

    const moneyFormatter = new Intl.NumberFormat(CONFIG.locale, {
        style: "currency",
        currency: CONFIG.currency
    });

    /**
     * Format a number as currency, e.g. 1234.5 → "$1,234.50".
     * @param {number} value
     * @returns {string}
     */
    function formatMoney(value) {
        return moneyFormatter.format(Number(value) || 0);
    }

    /**
     * Round to two decimals without floating point drift.
     * @param {number} value
     * @returns {number}
     */
    function round2(value) {
        return Math.round((Number(value) + Number.EPSILON) * 100) / 100;
    }

    /**
     * Escape text before inserting it with innerHTML.
     * @param {string} text
     * @returns {string}
     */
    function escapeHtml(text) {
        return String(text)
            .replace(/&/g, "&amp;")
            .replace(/</g, "&lt;")
            .replace(/>/g, "&gt;")
            .replace(/"/g, "&quot;")
            .replace(/'/g, "&#039;");
    }

    /**
     * Debounce a function so it only runs after the user stops typing.
     * @param {Function} fn
     * @param {number} [wait=180]
     * @returns {Function}
     */
    function debounce(fn, wait = 180) {
        let timer;
        return (...args) => {
            clearTimeout(timer);
            timer = setTimeout(() => fn(...args), wait);
        };
    }

    /**
     * Small LocalStorage wrapper. Fails silently in private mode or when
     * storage is blocked, so the demo keeps working without persistence.
     */
    const store = {
        get(key, fallback = null) {
            try {
                const raw = localStorage.getItem(CONFIG.storagePrefix + key);
                return raw === null ? fallback : JSON.parse(raw);
            } catch (error) {
                return fallback;
            }
        },
        set(key, value) {
            try {
                localStorage.setItem(CONFIG.storagePrefix + key, JSON.stringify(value));
            } catch (error) {
                /* Storage unavailable — the change simply won't persist. */
            }
        },
        remove(key) {
            try {
                localStorage.removeItem(CONFIG.storagePrefix + key);
            } catch (error) {
                /* Nothing to clean up. */
            }
        }
    };

    /** Read a CSS custom property from the root element. */
    function cssVar(name) {
        return getComputedStyle(document.documentElement).getPropertyValue(name).trim();
    }

    /** Path to a product illustration. */
    function productImage(key) {
        return `assets/images/products/${key}.svg`;
    }

    /** Find a catalog product by id. */
    function getProduct(id) {
        return CATALOG.find((product) => product.id === id) || null;
    }

    /** Category id → readable label. */
    const CATEGORY_LABELS = {
        electronics: "Electronics",
        fashion: "Fashion",
        grocery: "Grocery",
        cosmetics: "Cosmetics",
        home: "Home & Living",
        accessories: "Accessories"
    };

    /** Generate a short random reference such as "48K3QZ". */
    function randomRef(length = 6) {
        const chars = "ABCDEFGHJKLMNPQRSTUVWXYZ23456789";
        let out = "";
        for (let i = 0; i < length; i += 1) {
            out += chars[Math.floor(Math.random() * chars.length)];
        }
        return out;
    }

    /**
     * Deterministic pseudo-random generator so demo charts look the same on
     * every visit (mulberry32).
     * @param {number} seed
     * @returns {Function} Returns floats between 0 and 1.
     */
    function seededRandom(seed) {
        let t = seed >>> 0;
        return function () {
            t += 0x6D2B79F5;
            let r = Math.imul(t ^ (t >>> 15), 1 | t);
            r ^= r + Math.imul(r ^ (r >>> 7), 61 | r);
            return ((r ^ (r >>> 14)) >>> 0) / 4294967296;
        };
    }

    /** Turn a string into a numeric seed. */
    function hashString(text) {
        let hash = 2166136261;
        for (let i = 0; i < text.length; i += 1) {
            hash ^= text.charCodeAt(i);
            hash = Math.imul(hash, 16777619);
        }
        return hash >>> 0;
    }


    /* ========================================================================
       03. THEME MANAGEMENT
       Preferences are stored in LocalStorage and written to <html> as data
       attributes. A tiny inline script in each page's <head> applies them
       before first paint so there is no flash of the wrong theme.
       ======================================================================== */

    const THEME_DEFAULTS = {
        mode: "light",
        accent: "#4f46e5",
        header: "navy",
        font: "inter",
        density: "comfortable",
        width: "fluid",
        radius: "default"
    };

    let themePrefs = Object.assign({}, THEME_DEFAULTS, store.get("theme", {}));

    /** Convert "#2563EB" to "37, 99, 235". */
    function hexToRgb(hex) {
        const clean = hex.replace("#", "");
        const full = clean.length === 3 ? clean.split("").map((c) => c + c).join("") : clean;
        const num = parseInt(full, 16);
        return `${(num >> 16) & 255}, ${(num >> 8) & 255}, ${num & 255}`;
    }

    /** Darken a hex colour by a percentage (used for hover states). */
    function shadeHex(hex, percent) {
        const rgb = hexToRgb(hex).split(",").map((v) => parseInt(v, 10));
        const shaded = rgb.map((channel) => Math.max(0, Math.min(255, Math.round(channel * (1 - percent / 100)))));
        return "#" + shaded.map((c) => c.toString(16).padStart(2, "0")).join("");
    }

    /** Resolve "system" to "light" or "dark". */
    function resolvedMode(mode) {
        if (mode === "system") {
            return window.matchMedia("(prefers-color-scheme: dark)").matches ? "dark" : "light";
        }
        return mode;
    }

    /** Write the current preferences to the document. */
    function applyTheme() {
        const root = document.documentElement;
        root.setAttribute("data-bs-theme", resolvedMode(themePrefs.mode));
        root.setAttribute("data-font", themePrefs.font);
        root.setAttribute("data-density", themePrefs.density);
        root.setAttribute("data-width", themePrefs.width);
        root.setAttribute("data-radius", themePrefs.radius);
        root.setAttribute("data-header", themePrefs.header);
        root.style.setProperty("--app-primary", themePrefs.accent);
        root.style.setProperty("--app-primary-rgb", hexToRgb(themePrefs.accent));
        root.style.setProperty("--app-primary-hover", shadeHex(themePrefs.accent, 12));
        syncCustomizerControls();
    }

    /**
     * Update one or more preferences, persist them and refresh charts.
     * @param {Object} changes e.g. { mode: "dark" }
     */
    function setTheme(changes) {
        themePrefs = Object.assign({}, themePrefs, changes);
        store.set("theme", themePrefs);
        applyTheme();
        ChartsModule.refresh();
    }

    /** Reflect the active preferences on every customizer control. */
    function syncCustomizerControls() {
        const map = {
            "data-cz-mode": themePrefs.mode,
            "data-cz-font": themePrefs.font,
            "data-cz-density": themePrefs.density,
            "data-cz-width": themePrefs.width,
            "data-cz-radius": themePrefs.radius,
            "data-cz-header": themePrefs.header,
            "data-cz-preset": themePrefs.accent.toLowerCase()
        };

        Object.entries(map).forEach(([attr, value]) => {
            $$(`[${attr}]`).forEach((control) => {
                control.classList.toggle("active", control.getAttribute(attr).toLowerCase() === value);
                control.setAttribute("aria-pressed", control.classList.contains("active") ? "true" : "false");
            });
        });

        $$("[data-cz-custom]").forEach((input) => {
            input.value = themePrefs.accent;
        });

        $$("[data-theme-toggle] i").forEach((icon) => {
            const isDark = resolvedMode(themePrefs.mode) === "dark";
            icon.className = isDark ? "bi bi-sun" : "bi bi-moon-stars";
        });
    }

    function initThemeControls() {
        delegate("click", "[data-cz-mode]", (e, el) => setTheme({ mode: el.dataset.czMode }));
        delegate("click", "[data-cz-font]", (e, el) => setTheme({ font: el.dataset.czFont }));
        delegate("click", "[data-cz-density]", (e, el) => setTheme({ density: el.dataset.czDensity }));
        delegate("click", "[data-cz-width]", (e, el) => setTheme({ width: el.dataset.czWidth }));
        delegate("click", "[data-cz-radius]", (e, el) => setTheme({ radius: el.dataset.czRadius }));
        delegate("click", "[data-cz-header]", (e, el) => setTheme({ header: el.dataset.czHeader }));
        delegate("click", "[data-cz-preset]", (e, el) => setTheme({ accent: el.dataset.czPreset }));

        delegate("input", "[data-cz-custom]", debounce((e, el) => setTheme({ accent: el.value }), 120));

        delegate("click", "[data-cz-reset]", () => {
            themePrefs = Object.assign({}, THEME_DEFAULTS);
            store.remove("theme");
            applyTheme();
            ChartsModule.refresh();
            showToast("Appearance reset", "The default light retail theme has been restored.", "success");
        });

        delegate("click", "[data-theme-toggle]", () => {
            const next = resolvedMode(themePrefs.mode) === "dark" ? "light" : "dark";
            setTheme({ mode: next });
        });

        // Follow the operating system when the user chose "system".
        window.matchMedia("(prefers-color-scheme: dark)").addEventListener("change", () => {
            if (themePrefs.mode === "system") {
                applyTheme();
                ChartsModule.refresh();
            }
        });

        applyTheme();
    }


    /* ========================================================================
       04. NAVIGATION INTERACTIONS
       ======================================================================== */

    function initNavigation() {
        // Store selector — remembers the chosen branch.
        const savedStore = store.get("store", "S01");
        const applyStore = (id) => {
            const branch = STORES.find((s) => s.id === id) || STORES[0];
            $$("[data-store-label]").forEach((label) => {
                label.textContent = branch.name;
            });
            $$("[data-store-option]").forEach((option) => {
                option.classList.toggle("active", option.dataset.storeOption === branch.id);
            });
        };

        applyStore(savedStore);

        delegate("click", "[data-store-option]", (event, option) => {
            event.preventDefault();
            store.set("store", option.dataset.storeOption);
            applyStore(option.dataset.storeOption);
            showToast("Store switched", `You are now viewing ${option.textContent.trim()}.`, "info");
        });

        // Register status pill — reflects the shift state saved on the shift page.
        const registerOpen = store.get("registerOpen", true);
        updateRegisterPill(registerOpen);

        initHoverMenus();

        // Close the mobile menu when a link inside it is chosen.
        const mobileNav = $("#mobileNav");
        if (mobileNav && window.bootstrap) {
            $$("a.mobile-nav-link", mobileNav).forEach((link) => {
                link.addEventListener("click", () => bootstrap.Offcanvas.getOrCreateInstance(mobileNav).hide());
            });
        }

        // Keyboard shortcut: "/" or Ctrl/Cmd + K focuses global search.
        document.addEventListener("keydown", (event) => {
            const typing = ["INPUT", "TEXTAREA", "SELECT"].includes(document.activeElement.tagName);
            const searchInput = $("#globalSearch");
            if (!searchInput) {
                return;
            }
            if ((event.key === "/" && !typing) || ((event.ctrlKey || event.metaKey) && event.key.toLowerCase() === "k")) {
                event.preventDefault();
                searchInput.focus();
                searchInput.select();
            }
        });
    }

    /**
     * Desktop navigation opens on hover (mouse devices, 1200px and wider).
     * Click and keyboard still work, so touch screens and keyboard users are
     * unaffected. A short close delay lets the pointer travel into the menu.
     */
    function initHoverMenus() {
        if (!window.bootstrap) {
            return;
        }
        const hoverMode = window.matchMedia("(hover: hover) and (pointer: fine) and (min-width: 1200px)");

        $$(".nav-menu > .nav-item.dropdown").forEach((item) => {
            const toggle = $("[data-bs-toggle='dropdown']", item);
            const menu = $(".dropdown-menu", item);
            if (!toggle || !menu) {
                return;
            }
            const dropdown = bootstrap.Dropdown.getOrCreateInstance(toggle);
            let closeTimer;

            const open = () => {
                clearTimeout(closeTimer);
                // Close any sibling menu that is still open.
                $$(".nav-menu > .nav-item.dropdown > .show[data-bs-toggle='dropdown']").forEach((other) => {
                    if (other !== toggle) {
                        bootstrap.Dropdown.getOrCreateInstance(other).hide();
                    }
                });
                dropdown.show();
                keepMenuInView(menu);
            };

            item.addEventListener("mouseenter", () => {
                if (hoverMode.matches) {
                    open();
                }
            });

            item.addEventListener("mouseleave", () => {
                if (hoverMode.matches) {
                    closeTimer = setTimeout(() => dropdown.hide(), 160);
                }
            });

            // In hover mode a click keeps the menu open instead of toggling it shut.
            toggle.addEventListener("click", (event) => {
                if (hoverMode.matches) {
                    event.preventDefault();
                    event.stopPropagation();
                    open();
                }
            });

            toggle.addEventListener("shown.bs.dropdown", () => keepMenuInView(menu));
        });
    }

    /** Shift a wide menu left if it would run past the right edge of the window. */
    function keepMenuInView(menu) {
        menu.style.left = "";
        const rect = menu.getBoundingClientRect();
        const overflow = rect.right - (window.innerWidth - 16);
        if (overflow > 0) {
            menu.style.left = `${-overflow}px`;
        }
    }

    /** Show the register as open/closed in the topbar. */
    function updateRegisterPill(isOpen) {
        $$("[data-register-status]").forEach((pill) => {
            pill.classList.toggle("is-closed", !isOpen);
            const label = $("[data-register-label]", pill);
            if (label) {
                label.textContent = isOpen ? "REG-02 · Open" : "REG-02 · Closed";
            }
        });
    }


    /* ========================================================================
       05. GLOBAL SEARCH AND NOTIFICATIONS
       ======================================================================== */

    function initGlobalSearch() {
        const input = $("#globalSearch");
        const panel = $("#globalSearchResults");
        if (!input || !panel) {
            return;
        }

        let activeIndex = -1;

        const render = (query) => {
            const q = query.trim().toLowerCase();
            activeIndex = -1;

            if (!q) {
                panel.classList.remove("is-open");
                panel.innerHTML = "";
                return;
            }

            const pages = PAGE_INDEX.filter((p) => (p.title + " " + p.section).toLowerCase().includes(q)).slice(0, 6);
            const products = CATALOG.filter((p) => (p.name + " " + p.sku).toLowerCase().includes(q)).slice(0, 5);
            const customers = POS_CUSTOMERS.filter((c) => c.name.toLowerCase().includes(q)).slice(0, 4);

            let html = "";

            if (pages.length) {
                html += `<div class="search-group">Pages</div>`;
                html += pages.map((p) => `
                    <a class="search-result" href="${p.url}">
                        <i class="bi ${p.icon}"></i>
                        <div>${escapeHtml(p.title)}<small>${escapeHtml(p.section)}</small></div>
                    </a>`).join("");
            }

            if (products.length) {
                html += `<div class="search-group">Products</div>`;
                html += products.map((p) => `
                    <a class="search-result" href="product-details.html?id=${p.id}">
                        <img class="product-thumb thumb-sm" src="${productImage(p.image)}" alt="">
                        <div>${escapeHtml(p.name)}<small>${p.sku} · ${formatMoney(p.price)}</small></div>
                    </a>`).join("");
            }

            if (customers.length) {
                html += `<div class="search-group">Customers</div>`;
                html += customers.map((c) => `
                    <a class="search-result" href="customer-details.html?id=${c.id}">
                        <i class="bi bi-person"></i>
                        <div>${escapeHtml(c.name)}<small>${c.tier} member · ${c.points.toLocaleString()} pts</small></div>
                    </a>`).join("");
            }

            panel.innerHTML = html || `<div class="search-empty"><i class="bi bi-search d-block fs-4 mb-2"></i>No results for “${escapeHtml(query)}”</div>`;
            panel.classList.add("is-open");
        };

        input.addEventListener("input", debounce(() => render(input.value), 120));

        input.addEventListener("keydown", (event) => {
            const results = $$(".search-result", panel);
            if (event.key === "ArrowDown" || event.key === "ArrowUp") {
                event.preventDefault();
                if (!results.length) {
                    return;
                }
                activeIndex = event.key === "ArrowDown"
                    ? (activeIndex + 1) % results.length
                    : (activeIndex - 1 + results.length) % results.length;
                results.forEach((r, i) => r.classList.toggle("is-active", i === activeIndex));
            } else if (event.key === "Enter") {
                const target = results[activeIndex] || results[0];
                if (target) {
                    event.preventDefault();
                    window.location.href = target.getAttribute("href");
                }
            } else if (event.key === "Escape") {
                input.value = "";
                render("");
                input.blur();
            }
        });

        document.addEventListener("click", (event) => {
            if (!event.target.closest(".topbar-search")) {
                panel.classList.remove("is-open");
            }
        });
    }

    function initNotifications() {
        delegate("click", "[data-notif-mark-read]", (event) => {
            event.preventDefault();
            event.stopPropagation();
            $$(".notif-item.is-unread").forEach((item) => item.classList.remove("is-unread"));
            $$("[data-notif-dot]").forEach((dot) => dot.remove());
            $$("[data-notif-count]").forEach((count) => {
                count.textContent = "0 new";
            });
            showToast("All caught up", "Notifications marked as read.", "success");
        });
    }


    /* ========================================================================
       06. TABLE UTILITIES
       Any element with [data-table] gets search, filters, sorting,
       pagination, row selection and an empty state. Rows stay as plain HTML,
       so the markup is easy to edit or render server-side later.
       ======================================================================== */

    const tableRegistry = new Map();

    class DataTable {
        /**
         * @param {HTMLElement} root Wrapper carrying [data-table].
         */
        constructor(root) {
            this.root = root;
            this.table = $("table", root);
            this.tbody = this.table ? this.table.tBodies[0] : null;
            if (!this.tbody) {
                return;
            }

            this.rows = $$("tr", this.tbody);
            this.pageSize = parseInt(root.dataset.pageSize || "10", 10);
            this.page = 1;
            this.sort = { index: -1, dir: 1, type: "text" };
            this.query = "";
            this.filters = {};
            this.colCount = this.table.tHead ? this.table.tHead.rows[0].cells.length : 1;

            this.searchInput = $("[data-table-search]", root);
            this.info = $("[data-table-info]", root);
            this.pager = $("[data-table-pagination]", root);
            this.bulkBar = $("[data-bulk-bar]", root);

            this.emptyRow = document.createElement("tr");
            this.emptyRow.className = "table-empty-row";
            this.emptyRow.innerHTML = `
                <td colspan="${this.colCount}">
                    <i class="bi bi-inbox d-block fs-3 mb-2"></i>
                    <strong class="d-block text-heading">No matching records</strong>
                    <span>Try a different search term or clear the filters.</span>
                </td>`;

            this.bindEvents();
            this.update();
            tableRegistry.set(root, this);
        }

        bindEvents() {
            if (this.searchInput) {
                this.searchInput.addEventListener("input", debounce(() => {
                    this.query = this.searchInput.value.trim().toLowerCase();
                    this.page = 1;
                    this.update();
                }, 150));
            }

            $$("[data-table-filter]", this.root).forEach((select) => {
                select.addEventListener("change", () => {
                    this.filters[select.dataset.tableFilter] = select.value;
                    this.page = 1;
                    this.update();
                });
            });

            $$("[data-page-size-select]", this.root).forEach((select) => {
                select.addEventListener("change", () => {
                    this.pageSize = parseInt(select.value, 10);
                    this.page = 1;
                    this.update();
                });
            });

            $$("[data-table-reset]", this.root).forEach((button) => {
                button.addEventListener("click", () => this.reset());
            });

            if (this.table.tHead) {
                $$("th[data-sort]", this.table.tHead).forEach((th) => {
                    th.setAttribute("tabindex", "0");
                    const sortHandler = () => this.sortBy(th);
                    th.addEventListener("click", sortHandler);
                    th.addEventListener("keydown", (event) => {
                        if (event.key === "Enter" || event.key === " ") {
                            event.preventDefault();
                            sortHandler();
                        }
                    });
                });
            }

            if (this.pager) {
                this.pager.addEventListener("click", (event) => {
                    const link = event.target.closest("[data-page]");
                    if (!link) {
                        return;
                    }
                    event.preventDefault();
                    const target = link.dataset.page;
                    const totalPages = Math.max(1, Math.ceil(this.filtered.length / this.pageSize));
                    if (target === "prev") {
                        this.page = Math.max(1, this.page - 1);
                    } else if (target === "next") {
                        this.page = Math.min(totalPages, this.page + 1);
                    } else {
                        this.page = parseInt(target, 10);
                    }
                    this.update();
                });
            }

            const checkAll = $("[data-check-all]", this.root);
            if (checkAll) {
                checkAll.addEventListener("change", () => {
                    this.visibleRows().forEach((row) => {
                        const box = $("[data-row-check]", row);
                        if (box) {
                            box.checked = checkAll.checked;
                            row.classList.toggle("is-selected", checkAll.checked);
                        }
                    });
                    this.updateBulkBar();
                });
            }

            this.tbody.addEventListener("change", (event) => {
                if (event.target.matches("[data-row-check]")) {
                    event.target.closest("tr").classList.toggle("is-selected", event.target.checked);
                    this.updateBulkBar();
                }
            });

            $$("[data-bulk-clear]", this.root).forEach((button) => {
                button.addEventListener("click", () => this.clearSelection());
            });
        }

        /** Rows currently on screen. */
        visibleRows() {
            return this.rows.filter((row) => row.style.display !== "none" && this.tbody.contains(row));
        }

        selectedRows() {
            return this.rows.filter((row) => {
                const box = $("[data-row-check]", row);
                return box && box.checked && this.tbody.contains(row);
            });
        }

        clearSelection() {
            this.rows.forEach((row) => {
                const box = $("[data-row-check]", row);
                if (box) {
                    box.checked = false;
                }
                row.classList.remove("is-selected");
            });
            const checkAll = $("[data-check-all]", this.root);
            if (checkAll) {
                checkAll.checked = false;
            }
            this.updateBulkBar();
        }

        updateBulkBar() {
            if (!this.bulkBar) {
                return;
            }
            const count = this.selectedRows().length;
            this.bulkBar.classList.toggle("is-visible", count > 0);
            const label = $("[data-bulk-count]", this.bulkBar);
            if (label) {
                label.textContent = `${count} selected`;
            }
        }

        reset() {
            this.query = "";
            this.filters = {};
            if (this.searchInput) {
                this.searchInput.value = "";
            }
            $$("[data-table-filter]", this.root).forEach((select) => {
                select.value = "";
            });
            this.page = 1;
            this.update();
        }

        sortBy(th) {
            const index = Array.from(th.parentNode.cells).indexOf(th);
            if (this.sort.index === index) {
                this.sort.dir *= -1;
            } else {
                this.sort = { index, dir: 1, type: th.dataset.sortType || "text" };
            }

            $$("th[data-sort]", this.table.tHead).forEach((header) => {
                header.classList.remove("is-asc", "is-desc");
                header.removeAttribute("aria-sort");
            });
            th.classList.add(this.sort.dir === 1 ? "is-asc" : "is-desc");
            th.setAttribute("aria-sort", this.sort.dir === 1 ? "ascending" : "descending");

            const { type, dir } = this.sort;
            this.rows.sort((a, b) => {
                const cellA = a.cells[index];
                const cellB = b.cells[index];
                const rawA = cellA ? (cellA.dataset.value ?? cellA.textContent.trim()) : "";
                const rawB = cellB ? (cellB.dataset.value ?? cellB.textContent.trim()) : "";
                if (type === "number") {
                    const numA = parseFloat(String(rawA).replace(/[^0-9.-]/g, "")) || 0;
                    const numB = parseFloat(String(rawB).replace(/[^0-9.-]/g, "")) || 0;
                    return (numA - numB) * dir;
                }
                return String(rawA).localeCompare(String(rawB), undefined, { numeric: true }) * dir;
            });

            this.rows.forEach((row) => this.tbody.appendChild(row));
            this.update();
        }

        /** Apply search, filters and pagination, then redraw the footer. */
        update() {
            this.rows = this.rows.filter((row) => this.tbody.contains(row));

            this.filtered = this.rows.filter((row) => {
                if (this.query && !row.textContent.toLowerCase().includes(this.query)) {
                    return false;
                }
                return Object.entries(this.filters).every(([key, value]) => {
                    if (!value) {
                        return true;
                    }
                    const rowValue = (row.dataset[key] || "").toLowerCase();
                    return rowValue.split(" ").includes(value.toLowerCase()) || rowValue === value.toLowerCase();
                });
            });

            const total = this.filtered.length;
            const totalPages = Math.max(1, Math.ceil(total / this.pageSize));
            this.page = Math.min(this.page, totalPages);
            const start = (this.page - 1) * this.pageSize;
            const pageRows = new Set(this.filtered.slice(start, start + this.pageSize));

            this.rows.forEach((row) => {
                row.style.display = pageRows.has(row) ? "" : "none";
            });

            if (total === 0) {
                this.tbody.appendChild(this.emptyRow);
            } else if (this.emptyRow.parentNode) {
                this.emptyRow.remove();
            }

            if (this.info) {
                this.info.textContent = total === 0
                    ? "No entries"
                    : `Showing ${start + 1}–${Math.min(start + this.pageSize, total)} of ${total} entries`;
            }

            this.renderPager(totalPages);
            this.updateBulkBar();
        }

        renderPager(totalPages) {
            if (!this.pager) {
                return;
            }
            const items = [];
            const item = (label, page, opts = {}) => `
                <li class="page-item${opts.active ? " active" : ""}${opts.disabled ? " disabled" : ""}">
                    <a class="page-link" href="#" data-page="${page}"${opts.aria ? ` aria-label="${opts.aria}"` : ""}>${label}</a>
                </li>`;

            items.push(item('<i class="bi bi-chevron-left"></i>', "prev", { disabled: this.page === 1, aria: "Previous page" }));
            for (let p = 1; p <= totalPages; p += 1) {
                if (totalPages > 7 && p > 2 && p < totalPages - 1 && Math.abs(p - this.page) > 1) {
                    if (!items[items.length - 1].includes("…")) {
                        items.push('<li class="page-item disabled"><span class="page-link">…</span></li>');
                    }
                    continue;
                }
                items.push(item(p, p, { active: p === this.page }));
            }
            items.push(item('<i class="bi bi-chevron-right"></i>', "next", { disabled: this.page === totalPages, aria: "Next page" }));
            this.pager.innerHTML = items.join("");
        }

        /** Insert a new row at the top and refresh. */
        addRow(html) {
            const temp = document.createElement("tbody");
            temp.innerHTML = html.trim();
            const row = temp.firstElementChild;
            this.tbody.insertBefore(row, this.tbody.firstChild);
            this.rows.unshift(row);
            this.page = 1;
            this.update();
            return row;
        }

        /** Remove a row and refresh. */
        removeRow(row) {
            row.remove();
            this.update();
        }
    }

    function initTables() {
        $$("[data-table]").forEach((root) => new DataTable(root));

        // Bulk actions on selected rows.
        delegate("click", "[data-bulk-action]", async (event, button) => {
            const root = button.closest("[data-table]");
            const table = tableRegistry.get(root);
            if (!table) {
                return;
            }
            const selected = table.selectedRows();
            const action = button.dataset.bulkAction;

            if (action === "delete") {
                const ok = await confirmDialog({
                    title: `Delete ${selected.length} record${selected.length === 1 ? "" : "s"}?`,
                    message: "This removes the selected rows from the demo table. You can reload the page to restore them.",
                    confirmText: "Delete",
                    tone: "danger"
                });
                if (ok) {
                    selected.forEach((row) => table.removeRow(row));
                    table.clearSelection();
                    showToast("Records deleted", `${selected.length} row(s) removed.`, "success");
                }
            } else {
                showToast("Bulk action applied", `${button.textContent.trim()} applied to ${selected.length} row(s) (demo).`, "success");
                table.clearSelection();
            }
        });
    }


    /* ========================================================================
       07. PRODUCT CATALOG FUNCTIONALITY
       Product gallery, margin calculator, SKU generator and variant builder.
       ======================================================================== */

    function initProductGallery() {
        const main = $("#galleryMain");
        if (!main) {
            return;
        }
        delegate("click", "[data-gallery-thumb]", (event, thumb) => {
            main.src = thumb.dataset.galleryThumb;
            $$("[data-gallery-thumb]").forEach((t) => t.classList.toggle("active", t === thumb));
        });
    }

    function initMarginCalculator() {
        const cost = $("#pcCost");
        const price = $("#pcPrice");
        const output = $("[data-margin-output]");
        if (!cost || !price || !output) {
            return;
        }
        const update = () => {
            const c = parseFloat(cost.value) || 0;
            const p = parseFloat(price.value) || 0;
            if (p <= 0) {
                output.innerHTML = `<span class="text-muted">Enter a selling price to see the margin.</span>`;
                return;
            }
            const profit = p - c;
            const margin = (profit / p) * 100;
            const tone = margin < 15 ? "danger" : margin < 30 ? "warning" : "success";
            output.innerHTML = `
                <span class="status-badge status-${tone}">${margin.toFixed(1)}% margin</span>
                <span class="ms-2 text-muted">${formatMoney(profit)} profit per unit</span>`;
        };
        cost.addEventListener("input", update);
        price.addEventListener("input", update);
        update();
    }

    function initSkuGenerator() {
        delegate("click", "[data-generate-sku]", (event, button) => {
            const target = $(button.dataset.generateSku);
            const category = $("#pcCategory");
            if (!target) {
                return;
            }
            const prefix = category && category.value ? category.value.slice(0, 3).toUpperCase() : "GEN";
            target.value = `${prefix}-${randomRef(3)}-${Math.floor(100 + Math.random() * 900)}`;
            target.dispatchEvent(new Event("input"));
        });

        delegate("click", "[data-generate-barcode]", (event, button) => {
            const target = $(button.dataset.generateBarcode);
            if (target) {
                let code = "0";
                for (let i = 0; i < 11; i += 1) {
                    code += Math.floor(Math.random() * 10);
                }
                target.value = code;
            }
        });
    }

    /** Builds a size × colour matrix on product-variants.html. */
    function initVariantBuilder() {
        const form = $("#variantBuilderForm");
        const body = $("#variantMatrixBody");
        if (!form || !body) {
            return;
        }

        form.addEventListener("submit", (event) => {
            event.preventDefault();
            const sizes = $("#variantSizes").value.split(",").map((s) => s.trim()).filter(Boolean);
            const colors = $("#variantColors").value.split(",").map((s) => s.trim()).filter(Boolean);
            const basePrice = parseFloat($("#variantBasePrice").value) || 0;
            const baseSku = ($("#variantBaseSku").value || "SKU").toUpperCase();

            if (!sizes.length || !colors.length) {
                showToast("Add some options", "Enter at least one size and one colour, separated by commas.", "warning");
                return;
            }
            if (sizes.length * colors.length > 60) {
                showToast("Too many variants", "Keep the matrix under 60 combinations for this demo.", "warning");
                return;
            }

            body.innerHTML = sizes.flatMap((size) => colors.map((color) => `
                <tr>
                    <td><span class="size-pill">${escapeHtml(size)}</span></td>
                    <td>${escapeHtml(color)}</td>
                    <td class="font-mono text-xs">${escapeHtml(baseSku)}-${escapeHtml(size).toUpperCase()}-${escapeHtml(color).slice(0, 3).toUpperCase()}</td>
                    <td style="width: 140px;"><input type="number" class="form-control form-control-sm" value="${basePrice.toFixed(2)}" min="0" step="0.01" aria-label="Price"></td>
                    <td style="width: 110px;"><input type="number" class="form-control form-control-sm" value="0" min="0" aria-label="Opening stock"></td>
                    <td class="col-actions"><button type="button" class="btn btn-ghost btn-icon btn-sm" data-remove-variant aria-label="Remove variant"><i class="bi bi-x-lg"></i></button></td>
                </tr>`)).join("");

            const count = $("[data-variant-count]");
            if (count) {
                count.textContent = `${sizes.length * colors.length} variants`;
            }
            showToast("Matrix generated", `${sizes.length * colors.length} variants are ready to review.`, "success");
        });

        delegate("click", "[data-remove-variant]", (event, button) => {
            button.closest("tr").remove();
            const count = $("[data-variant-count]");
            if (count) {
                count.textContent = `${body.rows.length} variants`;
            }
        });
    }

    /** Bulk percentage price update on product-pricing.html. */
    function initBulkPricing() {
        const form = $("#bulkPriceForm");
        if (!form) {
            return;
        }
        form.addEventListener("submit", (event) => {
            event.preventDefault();
            const percent = parseFloat($("#bulkPercent").value);
            const category = $("#bulkCategory").value;
            if (Number.isNaN(percent) || percent < -50 || percent > 100) {
                showToast("Invalid change", "Use a value between -50% and 100%.", "danger");
                return;
            }
            let changed = 0;
            $$("[data-price-cell]").forEach((cell) => {
                const row = cell.closest("tr");
                if (category && row.dataset.category !== category) {
                    return;
                }
                const base = parseFloat(cell.dataset.base);
                const next = round2(base * (1 + percent / 100));
                cell.dataset.value = next;
                cell.innerHTML = `${formatMoney(next)} <small class="d-block text-xs ${percent >= 0 ? "text-success-app" : "text-danger-app"}">${percent >= 0 ? "+" : ""}${percent}%</small>`;
                changed += 1;
            });
            const modal = form.closest(".modal");
            if (modal) {
                bootstrap.Modal.getOrCreateInstance(modal).hide();
            }
            showToast("Prices updated", `${changed} price(s) adjusted by ${percent}% (demo only).`, "success");
        });
    }


    /* ========================================================================
       08. POS CART STATE AND CALCULATIONS
       The cart is shared by every POS page through LocalStorage, so a product
       added on the lookup page appears on the checkout screen too.
       ======================================================================== */

    const Cart = {
        state: null,

        /** Default empty cart. */
        blank() {
            return {
                orderNo: `ORD-${Math.floor(10000 + Math.random() * 89999)}`,
                items: [],
                customerId: "",
                discount: null,
                taxRate: store.get("taxRate", CONFIG.defaultTaxRate),
                note: ""
            };
        },

        load() {
            this.state = store.get("cart", null) || this.blank();
            return this;
        },

        save() {
            store.set("cart", this.state);
            document.dispatchEvent(new CustomEvent("cart:change"));
        },

        /** Available stock after demo sales have been deducted. */
        stockFor(productId) {
            const overrides = store.get("stock", {});
            const product = getProduct(productId);
            if (!product) {
                return 0;
            }
            return Object.prototype.hasOwnProperty.call(overrides, productId) ? overrides[productId] : product.stock;
        },

        qtyOf(productId) {
            const line = this.state.items.find((i) => i.id === productId);
            return line ? line.qty : 0;
        },

        /**
         * Add a product, respecting available stock.
         * @returns {boolean} true if the product was added.
         */
        add(productId, qty = 1) {
            const product = getProduct(productId);
            if (!product) {
                return false;
            }
            const available = this.stockFor(productId);
            const current = this.qtyOf(productId);

            if (available <= 0) {
                showToast("Out of stock", `${product.name} is not available at this store.`, "danger");
                return false;
            }
            if (current + qty > available) {
                showToast("Stock limit reached", `Only ${available} unit(s) of ${product.name} available.`, "warning");
                return false;
            }

            const line = this.state.items.find((i) => i.id === productId);
            if (line) {
                line.qty += qty;
            } else {
                this.state.items.push({ id: productId, qty });
            }
            this.save();
            return true;
        },

        /** Set an exact quantity; 0 removes the line. */
        setQty(productId, qty) {
            const product = getProduct(productId);
            const available = this.stockFor(productId);
            let next = parseInt(qty, 10);

            if (Number.isNaN(next) || next < 0) {
                showToast("Invalid quantity", "Quantity must be a whole number of 0 or more.", "warning");
                this.save();
                return;
            }
            if (next > available) {
                showToast("Stock limit reached", `Only ${available} unit(s) of ${product.name} available.`, "warning");
                next = available;
            }
            if (next === 0) {
                this.remove(productId);
                return;
            }
            const line = this.state.items.find((i) => i.id === productId);
            if (line) {
                line.qty = next;
            }
            this.save();
        },

        remove(productId) {
            this.state.items = this.state.items.filter((i) => i.id !== productId);
            this.save();
        },

        clear() {
            const taxRate = this.state.taxRate;
            this.state = this.blank();
            this.state.taxRate = taxRate;
            this.save();
        },

        count() {
            return this.state.items.reduce((sum, i) => sum + i.qty, 0);
        },

        /**
         * All money values for the current cart.
         * Discount is applied before tax, and never exceeds the subtotal.
         */
        totals() {
            const subtotal = round2(this.state.items.reduce((sum, line) => {
                const product = getProduct(line.id);
                return sum + (product ? product.price * line.qty : 0);
            }, 0));

            let discount = 0;
            const d = this.state.discount;
            if (d) {
                discount = d.type === "percent" ? subtotal * (d.value / 100) : d.value;
            }
            discount = round2(Math.min(discount, subtotal));

            const taxable = subtotal - discount;
            const tax = round2(taxable * (this.state.taxRate / 100));
            const total = round2(taxable + tax);

            return { subtotal, discount, tax, total, taxRate: this.state.taxRate };
        },

        customer() {
            return POS_CUSTOMERS.find((c) => c.id === this.state.customerId) || null;
        }
    };

    /* ---------- POS catalog (product grid on pos.html and pos-cart.html) ---------- */

    const PosCatalog = {
        category: "all",
        query: "",
        view: store.get("posView", "grid"),

        init() {
            this.grid = $("#posGrid");
            if (!this.grid) {
                return;
            }
            this.limit = parseInt(this.grid.dataset.limit || "0", 10);
            this.renderChips();
            this.bind();
            this.applyView();
            this.render();
        },

        renderChips() {
            const chips = $("#posCategoryChips");
            if (!chips) {
                return;
            }
            const counts = CATALOG.reduce((acc, p) => {
                acc[p.category] = (acc[p.category] || 0) + 1;
                return acc;
            }, {});
            const icons = {
                electronics: "bi-cpu",
                fashion: "bi-bag",
                grocery: "bi-basket",
                cosmetics: "bi-droplet",
                home: "bi-lamp",
                accessories: "bi-watch"
            };
            chips.innerHTML = `
                <button type="button" class="chip active" data-pos-category="all"><i class="bi bi-grid"></i>All items <span class="chip-count">${CATALOG.length}</span></button>
                ${Object.keys(CATEGORY_LABELS).map((key) => `
                <button type="button" class="chip" data-pos-category="${key}"><i class="bi ${icons[key]}"></i>${CATEGORY_LABELS[key]} <span class="chip-count">${counts[key] || 0}</span></button>`).join("")}`;
        },

        bind() {
            const search = $("#posSearch");
            if (search) {
                search.addEventListener("input", debounce(() => {
                    this.query = search.value.trim().toLowerCase();
                    this.render();
                }, 100));
            }

            delegate("click", "[data-pos-category]", (event, chip) => {
                this.category = chip.dataset.posCategory;
                $$("[data-pos-category]").forEach((c) => c.classList.toggle("active", c === chip));
                this.render();
            });

            delegate("click", "[data-pos-view]", (event, button) => {
                this.view = button.dataset.posView;
                store.set("posView", this.view);
                this.applyView();
            });

            delegate("click", "[data-pos-add]", (event, tile) => {
                const product = getProduct(tile.dataset.posAdd);
                if (Cart.add(tile.dataset.posAdd)) {
                    showToast("Added to cart", product.name, "success", 1400);
                }
            });

            // Barcode / SKU form: exact match adds straight to the cart.
            const barcodeForm = $("#posBarcodeForm");
            if (barcodeForm) {
                barcodeForm.addEventListener("submit", (event) => {
                    event.preventDefault();
                    const input = $("#posBarcode");
                    const code = input.value.trim().toUpperCase();
                    if (!code) {
                        input.focus();
                        return;
                    }
                    const match = CATALOG.find((p) => p.sku.toUpperCase() === code || p.barcode === code);
                    if (!match) {
                        showToast("No product found", `Nothing matches barcode or SKU “${escapeHtml(code)}”.`, "danger");
                        input.select();
                        return;
                    }
                    if (Cart.add(match.id)) {
                        showToast("Scanned", `${match.name} added to the cart.`, "success", 1400);
                    }
                    input.value = "";
                    input.focus();
                });
            }

            document.addEventListener("cart:change", () => this.render());
        },

        applyView() {
            this.grid.classList.toggle("is-list", this.view === "list");
            $$("[data-pos-view]").forEach((b) => b.classList.toggle("active", b.dataset.posView === this.view));
        },

        render() {
            let list = CATALOG.filter((p) => {
                const inCategory = this.category === "all" || p.category === this.category;
                const matches = !this.query || `${p.name} ${p.sku} ${p.barcode}`.toLowerCase().includes(this.query);
                return inCategory && matches;
            });

            if (this.limit) {
                list = list.filter((p) => Cart.stockFor(p.id) > 0 && !Cart.qtyOf(p.id)).slice(0, this.limit);
            }

            const count = $("#posResultCount");
            if (count) {
                count.textContent = `${list.length} product${list.length === 1 ? "" : "s"}`;
            }

            if (!list.length) {
                this.grid.innerHTML = `
                    <div class="empty-state" style="grid-column: 1 / -1;">
                        <span class="icon-box icon-lg tone-neutral"><i class="bi bi-search"></i></span>
                        <h3>No products found</h3>
                        <p>Try another name, SKU or category. Scanned barcodes must match exactly.</p>
                    </div>`;
                return;
            }

            this.grid.innerHTML = list.map((p) => {
                const stock = Cart.stockFor(p.id);
                const inCart = Cart.qtyOf(p.id);
                const state = stock <= 0 ? "out" : stock <= p.reorder ? "low" : "in";
                const stockLabel = state === "out" ? "Out of stock" : state === "low" ? `Low · ${stock} left` : `${stock} in stock`;
                return `
                    <button type="button" class="pos-product${stock <= 0 ? " is-unavailable" : ""}${inCart ? " is-in-cart" : ""}"
                        data-pos-add="${p.id}" ${stock <= 0 ? 'aria-disabled="true"' : ""} aria-label="Add ${escapeHtml(p.name)} to cart">
                        ${inCart ? `<span class="pos-qty-badge">${inCart}</span>` : ""}
                        <img class="pos-thumb" src="${productImage(p.image)}" alt="" loading="lazy">
                        <span class="pos-body">
                            <span class="pos-name">${escapeHtml(p.name)}</span>
                            <span class="pos-sku">${p.sku}</span>
                            <span class="pos-foot">
                                <span class="pos-price">${formatMoney(p.price)}</span>
                                <span class="stock-tag ${state}">${stockLabel}</span>
                            </span>
                        </span>
                    </button>`;
            }).join("");
        }
    };

    /* ---------- Cart rendering (shared by all POS pages) ---------- */

    const CartView = {
        init() {
            const hasCartUi = $("#cartItems") || $("#cartTableBody") || $("[data-cart-total]") || $("#paySummaryItems");
            if (!hasCartUi) {
                return;
            }
            this.populateCustomers();
            this.populateTaxRates();
            this.bind();
            this.render();
            document.addEventListener("cart:change", () => this.render());
        },

        populateCustomers() {
            $$("[data-cart-customer]").forEach((select) => {
                select.innerHTML = `<option value="">Walk-in customer</option>` +
                    POS_CUSTOMERS.map((c) => `<option value="${c.id}">${escapeHtml(c.name)} · ${c.tier}</option>`).join("");
                select.addEventListener("change", () => {
                    Cart.state.customerId = select.value;
                    Cart.save();
                    const customer = Cart.customer();
                    if (customer) {
                        showToast("Customer attached", `${customer.name} will earn loyalty points on this sale.`, "info", 1800);
                    }
                });
            });
        },

        populateTaxRates() {
            $$("[data-cart-tax-select]").forEach((select) => {
                select.addEventListener("change", () => {
                    const rate = parseFloat(select.value);
                    Cart.state.taxRate = Number.isNaN(rate) ? CONFIG.defaultTaxRate : rate;
                    store.set("taxRate", Cart.state.taxRate);
                    Cart.save();
                });
            });
        },

        bind() {
            delegate("click", "[data-qty-inc]", (event, button) => {
                const id = button.dataset.qtyInc;
                Cart.add(id, 1);
            });

            delegate("click", "[data-qty-dec]", (event, button) => {
                const id = button.dataset.qtyDec;
                Cart.setQty(id, Cart.qtyOf(id) - 1);
            });

            delegate("change", "[data-qty-input]", (event, input) => {
                Cart.setQty(input.dataset.qtyInput, input.value);
            });

            delegate("click", "[data-cart-remove]", (event, button) => {
                const product = getProduct(button.dataset.cartRemove);
                Cart.remove(button.dataset.cartRemove);
                showToast("Item removed", product ? product.name : "", "info", 1400);
            });

            delegate("click", "[data-cart-action]", async (event, button) => {
                const action = button.dataset.cartAction;

                if (action === "clear") {
                    if (!Cart.state.items.length) {
                        showToast("Cart is already empty", "Add products to start a sale.", "info");
                        return;
                    }
                    const ok = await confirmDialog({
                        title: "Clear the current cart?",
                        message: `All ${Cart.count()} item(s), the discount and the attached customer will be removed from this sale.`,
                        confirmText: "Clear cart",
                        tone: "danger"
                    });
                    if (ok) {
                        Cart.clear();
                        showToast("Cart cleared", "Ready for a new sale.", "success");
                    }
                }

                if (action === "hold") {
                    holdCurrentOrder();
                }

                if (action === "pay") {
                    if (!Cart.state.items.length) {
                        showToast("Cart is empty", "Add at least one product before taking payment.", "warning");
                        return;
                    }
                    const modal = $("#paymentModal");
                    if (modal) {
                        Payment.reset(modal);
                        bootstrap.Modal.getOrCreateInstance(modal).show();
                    } else {
                        window.location.href = "pos-payment.html";
                    }
                }

                if (action === "discount") {
                    const modal = $("#discountModal");
                    if (modal) {
                        bootstrap.Modal.getOrCreateInstance(modal).show();
                    }
                }
            });

            delegate("click", "[data-load-demo-cart]", () => {
                loadDemoCart();
                showToast("Demo cart loaded", "Three sample products were added.", "success");
            });

            this.bindDiscountForm();
        },

        bindDiscountForm() {
            const form = $("#discountForm");
            if (!form) {
                return;
            }
            const feedback = $("#discountFeedback");

            form.addEventListener("submit", (event) => {
                event.preventDefault();
                const totals = Cart.totals();
                const codeInput = $("#couponCode");
                const code = codeInput.value.trim().toUpperCase();
                const type = ($("input[name='discountType']:checked", form) || {}).value || "percent";
                const valueInput = $("#discountValue");
                const value = parseFloat(valueInput.value);

                const fail = (message) => {
                    feedback.textContent = message;
                    feedback.classList.remove("d-none");
                };
                feedback.classList.add("d-none");

                if (!Cart.state.items.length) {
                    fail("Add products to the cart before applying a discount.");
                    return;
                }

                if (code) {
                    const coupon = CONFIG.demoCoupons[code];
                    if (!coupon) {
                        fail(`“${code}” is not a valid coupon. Try SAVE10, WELCOME5 or VIP15.`);
                        return;
                    }
                    Cart.state.discount = { type: coupon.type, value: coupon.value, label: `${code} · ${coupon.label}` };
                } else {
                    if (Number.isNaN(value) || value <= 0) {
                        fail("Enter a discount greater than zero, or a coupon code.");
                        return;
                    }
                    if (type === "percent" && value > 100) {
                        fail("A percentage discount cannot be more than 100%.");
                        return;
                    }
                    if (type === "fixed" && value > totals.subtotal) {
                        fail(`A fixed discount cannot exceed the subtotal of ${formatMoney(totals.subtotal)}.`);
                        return;
                    }
                    Cart.state.discount = {
                        type,
                        value,
                        label: type === "percent" ? `${value}% manual discount` : `${formatMoney(value)} manual discount`
                    };
                }

                Cart.save();
                form.reset();
                bootstrap.Modal.getOrCreateInstance(form.closest(".modal")).hide();
                showToast("Discount applied", Cart.state.discount.label, "success");
            });

            delegate("click", "[data-discount-remove]", () => {
                Cart.state.discount = null;
                Cart.save();
                const modal = form.closest(".modal");
                if (modal) {
                    bootstrap.Modal.getOrCreateInstance(modal).hide();
                }
                showToast("Discount removed", "Prices are back to normal.", "info");
            });

            delegate("click", "[data-discount-preset]", (event, button) => {
                $("#discountValue").value = button.dataset.discountPreset;
                $("#discTypePercent").checked = true;
                $("#couponCode").value = "";
            });
        },

        lineHtml(line) {
            const p = getProduct(line.id);
            const max = Cart.stockFor(line.id);
            return `
                <div class="cart-item">
                    <img class="product-thumb" src="${productImage(p.image)}" alt="">
                    <div class="min-w-0">
                        <div class="ci-name" title="${escapeHtml(p.name)}">${escapeHtml(p.name)}</div>
                        <div class="ci-meta">${formatMoney(p.price)} · ${p.sku}</div>
                    </div>
                    <div class="ci-total">${formatMoney(p.price * line.qty)}</div>
                    <div class="qty-stepper" style="grid-column: 2;">
                        <button type="button" data-qty-dec="${p.id}" aria-label="Decrease quantity"><i class="bi bi-dash"></i></button>
                        <input type="number" min="0" max="${max}" value="${line.qty}" data-qty-input="${p.id}" aria-label="Quantity for ${escapeHtml(p.name)}">
                        <button type="button" data-qty-inc="${p.id}" aria-label="Increase quantity" ${line.qty >= max ? "disabled" : ""}><i class="bi bi-plus"></i></button>
                    </div>
                    <div class="ci-actions">
                        <button type="button" class="btn btn-ghost btn-icon btn-sm" data-cart-remove="${p.id}" aria-label="Remove ${escapeHtml(p.name)}"><i class="bi bi-trash3"></i></button>
                    </div>
                </div>`;
        },

        tableRowHtml(line) {
            const p = getProduct(line.id);
            const max = Cart.stockFor(line.id);
            return `
                <tr>
                    <td>
                        <div class="cell-product">
                            <img class="product-thumb" src="${productImage(p.image)}" alt="">
                            <div>
                                <span class="cell-title">${escapeHtml(p.name)}</span>
                                <span class="cell-sub">${p.sku} · ${CATEGORY_LABELS[p.category]}</span>
                            </div>
                        </div>
                    </td>
                    <td class="table-num">${formatMoney(p.price)}</td>
                    <td>
                        <div class="qty-stepper">
                            <button type="button" data-qty-dec="${p.id}" aria-label="Decrease quantity"><i class="bi bi-dash"></i></button>
                            <input type="number" min="0" max="${max}" value="${line.qty}" data-qty-input="${p.id}" aria-label="Quantity">
                            <button type="button" data-qty-inc="${p.id}" aria-label="Increase quantity" ${line.qty >= max ? "disabled" : ""}><i class="bi bi-plus"></i></button>
                        </div>
                        <small class="d-block text-muted mt-1">${max} available</small>
                    </td>
                    <td class="table-num fw-semibold">${formatMoney(p.price * line.qty)}</td>
                    <td class="col-actions">
                        <button type="button" class="btn btn-soft-danger btn-sm" data-cart-remove="${p.id}"><i class="bi bi-trash3"></i>Remove</button>
                    </td>
                </tr>`;
        },

        render() {
            const items = Cart.state.items.filter((line) => getProduct(line.id));
            const totals = Cart.totals();
            const customer = Cart.customer();

            const list = $("#cartItems");
            if (list) {
                list.innerHTML = items.length ? items.map((line) => this.lineHtml(line)).join("") : `
                    <div class="cart-empty">
                        <span class="icon-box icon-lg tone-primary"><i class="bi bi-cart3"></i></span>
                        <strong class="text-heading">Cart is empty</strong>
                        <span class="small">Tap a product, search by name or scan a barcode to begin.</span>
                    </div>`;
            }

            const tableBody = $("#cartTableBody");
            if (tableBody) {
                tableBody.innerHTML = items.length ? items.map((line) => this.tableRowHtml(line)).join("") : `
                    <tr class="table-empty-row"><td colspan="5">
                        <i class="bi bi-cart3 d-block fs-3 mb-2"></i>
                        <strong class="d-block text-heading">No items in this order</strong>
                        <span>Add products from the suggestions below or open the <a href="pos.html">checkout screen</a>.</span>
                    </td></tr>`;
            }

            const summaryList = $("#paySummaryItems");
            if (summaryList) {
                summaryList.innerHTML = items.length ? items.map((line) => {
                    const p = getProduct(line.id);
                    return `
                        <li>
                            <img class="product-thumb thumb-sm" src="${productImage(p.image)}" alt="">
                            <div class="list-main">
                                <span class="list-title">${escapeHtml(p.name)}</span>
                                <span class="list-sub">${line.qty} × ${formatMoney(p.price)}</span>
                            </div>
                            <div class="list-end fw-semibold">${formatMoney(p.price * line.qty)}</div>
                        </li>`;
                }).join("") : `
                    <li class="d-block text-center py-4">
                        <span class="icon-box icon-lg tone-neutral mx-auto mb-2"><i class="bi bi-cart-x"></i></span>
                        <strong class="d-block text-heading">No active order</strong>
                        <span class="small text-muted d-block mb-3">Build a cart on the checkout screen or load a sample order.</span>
                        <button type="button" class="btn btn-soft-primary btn-sm" data-load-demo-cart><i class="bi bi-magic"></i>Load demo cart</button>
                    </li>`;
            }

            const setText = (selector, text) => $$(selector).forEach((node) => {
                node.textContent = text;
            });

            setText("[data-cart-subtotal]", formatMoney(totals.subtotal));
            setText("[data-cart-discount]", totals.discount ? `−${formatMoney(totals.discount)}` : formatMoney(0));
            setText("[data-cart-tax]", formatMoney(totals.tax));
            setText("[data-cart-tax-rate]", `${totals.taxRate}%`);
            setText("[data-cart-total]", formatMoney(totals.total));
            setText("[data-cart-count]", `${Cart.count()} item${Cart.count() === 1 ? "" : "s"}`);
            setText("[data-cart-order-no]", `#${Cart.state.orderNo}`);
            setText("[data-cart-discount-label]", Cart.state.discount ? Cart.state.discount.label : "No discount applied");

            $$("[data-cart-discount-row]").forEach((row) => row.classList.toggle("d-none", !totals.discount));
            $$("[data-cart-customer]").forEach((select) => {
                select.value = Cart.state.customerId;
            });
            $$("[data-cart-tax-select]").forEach((select) => {
                select.value = String(Cart.state.taxRate);
            });
            $$("[data-cart-loyalty]").forEach((chip) => {
                chip.classList.toggle("d-none", !customer);
                chip.textContent = customer ? `${customer.points.toLocaleString()} pts` : "";
            });
            $$("[data-cart-requires-items]").forEach((button) => {
                button.disabled = !items.length;
            });

            const held = getHeldOrders();
            setText("[data-held-count]", String(held.length));
        }
    };

    /** Put three sample products in the cart (used on payment/receipt pages). */
    function loadDemoCart() {
        Cart.clear();
        ["P1001", "P1012", "P1019"].forEach((id, index) => Cart.add(id, index === 1 ? 2 : 1));
    }

    /* ---------- Held (suspended) orders ---------- */

    function getHeldOrders() {
        let held = store.get("held", null);
        if (held === null) {
            // Seed two example suspended sales on first visit.
            held = [
                { ref: "HLD-7Q2K", heldAt: "Today, 10:42", cashier: "Emily Carter", note: "Customer went to fetch wallet", cart: { orderNo: "ORD-55120", items: [{ id: "P1008", qty: 3 }, { id: "P1009", qty: 1 }], customerId: "C2006", discount: null, taxRate: CONFIG.defaultTaxRate } },
                { ref: "HLD-3MZP", heldAt: "Today, 09:15", cashier: "Owen Price", note: "Price check on lamp", cart: { orderNo: "ORD-55104", items: [{ id: "P1020", qty: 1 }, { id: "P1022", qty: 2 }, { id: "P1019", qty: 4 }], customerId: "", discount: { type: "percent", value: 10, label: "SAVE10 · 10% off storewide" }, taxRate: CONFIG.defaultTaxRate } }
            ];
            store.set("held", held);
        }
        return held;
    }

    function holdCurrentOrder() {
        if (!Cart.state.items.length) {
            showToast("Nothing to hold", "Add products before suspending a sale.", "warning");
            return;
        }
        const held = getHeldOrders();
        const now = new Date();
        held.unshift({
            ref: `HLD-${randomRef(4)}`,
            heldAt: `Today, ${now.toLocaleTimeString(CONFIG.locale, { hour: "2-digit", minute: "2-digit" })}`,
            cashier: "Emily Carter",
            note: "",
            cart: JSON.parse(JSON.stringify(Cart.state))
        });
        store.set("held", held);
        Cart.clear();
        renderHeldOrders();
        showToast("Sale on hold", "The order was suspended. Restore it from Held orders.", "success");
    }

    function restoreHeldOrder(ref) {
        const held = getHeldOrders();
        const order = held.find((h) => h.ref === ref);
        if (!order) {
            return;
        }
        if (Cart.state.items.length) {
            // Park the current cart instead of losing it.
            holdCurrentOrder();
        }
        Cart.state = Object.assign(Cart.blank(), order.cart);
        Cart.save();
        store.set("held", getHeldOrders().filter((h) => h.ref !== ref));
        renderHeldOrders();
        showToast("Order restored", `${ref} is back in the cart.`, "success");
    }

    function heldTotal(order) {
        const subtotal = order.cart.items.reduce((sum, line) => {
            const p = getProduct(line.id);
            return sum + (p ? p.price * line.qty : 0);
        }, 0);
        let discount = 0;
        if (order.cart.discount) {
            discount = order.cart.discount.type === "percent" ? subtotal * order.cart.discount.value / 100 : order.cart.discount.value;
        }
        return round2((subtotal - Math.min(discount, subtotal)) * (1 + order.cart.taxRate / 100));
    }

    /** Render held orders into every [data-held-list] container. */
    function renderHeldOrders() {
        const held = getHeldOrders();
        $$("[data-held-count]").forEach((node) => {
            node.textContent = String(held.length);
        });

        $$("[data-held-list]").forEach((container) => {
            const compact = container.dataset.heldList === "compact";
            if (!held.length) {
                container.innerHTML = `
                    <div class="empty-state ${compact ? "py-4" : ""}" style="grid-column: 1 / -1;">
                        <span class="icon-box icon-lg tone-neutral"><i class="bi bi-pause-circle"></i></span>
                        <h3>No held orders</h3>
                        <p>Suspended sales appear here. Use “Hold” on the checkout screen to park an order.</p>
                        <a class="btn btn-primary" href="pos.html"><i class="bi bi-upc-scan"></i>Open checkout</a>
                    </div>`;
                return;
            }

            container.innerHTML = held.map((order) => {
                const customer = POS_CUSTOMERS.find((c) => c.id === order.cart.customerId);
                const qty = order.cart.items.reduce((s, i) => s + i.qty, 0);
                const thumbs = order.cart.items.slice(0, 4).map((line) => {
                    const p = getProduct(line.id);
                    return p ? `<img class="product-thumb thumb-sm" src="${productImage(p.image)}" alt="${escapeHtml(p.name)}" title="${escapeHtml(p.name)}">` : "";
                }).join("");

                if (compact) {
                    return `
                        <div class="d-flex align-items-center gap-3 py-3 border-bottom">
                            <div class="d-flex gap-1">${thumbs}</div>
                            <div class="flex-grow-1 min-w-0">
                                <strong class="d-block text-heading">${order.ref} · ${formatMoney(heldTotal(order))}</strong>
                                <small class="text-muted">${qty} item(s) · ${customer ? escapeHtml(customer.name) : "Walk-in"} · ${order.heldAt}</small>
                            </div>
                            <button type="button" class="btn btn-soft-primary btn-sm" data-held-restore="${order.ref}"><i class="bi bi-arrow-counterclockwise"></i>Restore</button>
                        </div>`;
                }

                return `
                    <div class="col-md-6 col-xxl-4">
                        <div class="card h-100">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start mb-3">
                                    <div>
                                        <span class="table-id">${order.ref}</span>
                                        <h3 class="h6 mb-0 mt-1">${customer ? escapeHtml(customer.name) : "Walk-in customer"}</h3>
                                    </div>
                                    <span class="status-badge status-warning">On hold</span>
                                </div>
                                <div class="d-flex gap-1 mb-3">${thumbs}</div>
                                <dl class="detail-list mb-3">
                                    <dt>Items</dt><dd>${qty}</dd>
                                    <dt>Held at</dt><dd>${order.heldAt}</dd>
                                    <dt>Cashier</dt><dd>${escapeHtml(order.cashier)}</dd>
                                    <dt>Discount</dt><dd>${order.cart.discount ? escapeHtml(order.cart.discount.label.split(" · ")[0]) : "—"}</dd>
                                </dl>
                                ${order.note ? `<p class="small text-muted mb-3"><i class="bi bi-chat-left-text me-1"></i>${escapeHtml(order.note)}</p>` : ""}
                                <div class="d-flex align-items-center justify-content-between pt-3 border-top">
                                    <strong class="fs-5 text-heading">${formatMoney(heldTotal(order))}</strong>
                                    <div class="d-flex gap-2">
                                        <button type="button" class="btn btn-ghost btn-icon btn-sm" data-held-delete="${order.ref}" aria-label="Discard ${order.ref}"><i class="bi bi-trash3"></i></button>
                                        <button type="button" class="btn btn-primary btn-sm" data-held-restore="${order.ref}" data-held-go="pos.html"><i class="bi bi-arrow-counterclockwise"></i>Restore to cart</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>`;
            }).join("");
        });
    }

    function initHeldOrders() {
        renderHeldOrders();

        delegate("click", "[data-held-restore]", (event, button) => {
            // Read everything we need before re-rendering removes the button.
            const modal = button.closest(".modal");
            const goTo = button.dataset.heldGo;
            restoreHeldOrder(button.dataset.heldRestore);
            if (modal) {
                bootstrap.Modal.getOrCreateInstance(modal).hide();
            }
            if (goTo) {
                setTimeout(() => {
                    window.location.href = goTo;
                }, 600);
            }
        });

        delegate("click", "[data-held-delete]", async (event, button) => {
            const ok = await confirmDialog({
                title: `Discard ${button.dataset.heldDelete}?`,
                message: "The suspended sale will be deleted and its items released back to stock.",
                confirmText: "Discard order",
                tone: "danger"
            });
            if (ok) {
                store.set("held", getHeldOrders().filter((h) => h.ref !== button.dataset.heldDelete));
                renderHeldOrders();
                showToast("Held order discarded", button.dataset.heldDelete, "success");
            }
        });
    }


    /* ========================================================================
       09. CHECKOUT AND PAYMENT SIMULATION
       Every [data-payment] block is a self-contained tender form. It never
       asks for card numbers — card and mobile payments are "approved" by a
       simulated terminal after a short delay.
       ======================================================================== */

    const Payment = {
        init() {
            $$("[data-payment]").forEach((root) => this.bind(root));
        },

        /** Reset a payment block back to the method selection step. */
        reset(root) {
            const scope = root.matches("[data-payment]") ? root : $("[data-payment]", root);
            if (!scope) {
                return;
            }
            $$("[data-pay-step]", scope).forEach((step) => step.classList.toggle("d-none", step.dataset.payStep !== "form"));
            const cash = $("input[name='payMethod'][value='cash']", scope);
            if (cash) {
                cash.checked = true;
            }
            const tender = $("[data-tender]", scope);
            if (tender) {
                tender.value = "";
            }
            const gift = $("[data-gift-code]", scope);
            if (gift) {
                gift.value = "";
            }
            const giftResult = $("[data-gift-result]", scope);
            if (giftResult) {
                giftResult.innerHTML = "";
            }
            this.showPanel(scope);
            this.updateTender(scope);
        },

        showPanel(root) {
            const method = ($("input[name='payMethod']:checked", root) || {}).value || "cash";
            $$("[data-pay-panel]", root).forEach((panel) => panel.classList.toggle("d-none", panel.dataset.payPanel !== method));
            this.updateTender(root);
        },

        updateTender(root) {
            const totals = Cart.totals();
            $$("[data-pay-total]", root).forEach((node) => {
                node.textContent = formatMoney(totals.total);
            });

            const tenderInput = $("[data-tender]", root);
            if (tenderInput) {
                const tendered = parseFloat(tenderInput.value) || 0;
                const diff = round2(tendered - totals.total);
                const changeTile = $("[data-tender-change]", root);
                if (changeTile) {
                    const tile = changeTile.closest(".metric-tile");
                    changeTile.textContent = formatMoney(Math.abs(diff));
                    tile.classList.toggle("is-change", diff >= 0 && tendered > 0);
                    tile.classList.toggle("is-short", diff < 0 && tendered > 0);
                    const label = $(".metric-label", tile);
                    if (label) {
                        label.textContent = diff < 0 && tendered > 0 ? "Amount short" : "Change due";
                    }
                }
            }

            const splitCash = $("[data-split-cash]", root);
            const splitCard = $("[data-split-card]", root);
            if (splitCash && splitCard) {
                const cashPart = Math.min(parseFloat(splitCash.value) || 0, totals.total);
                splitCard.textContent = formatMoney(round2(totals.total - cashPart));
            }
        },

        bind(root) {
            $$("input[name='payMethod']", root).forEach((radio) => {
                radio.addEventListener("change", () => this.showPanel(root));
            });

            const tender = $("[data-tender]", root);
            if (tender) {
                tender.addEventListener("input", () => this.updateTender(root));
            }

            const splitCash = $("[data-split-cash]", root);
            if (splitCash) {
                splitCash.addEventListener("input", () => this.updateTender(root));
            }

            $$("[data-quick-cash]", root).forEach((button) => {
                button.addEventListener("click", () => {
                    const total = Cart.totals().total;
                    const value = button.dataset.quickCash;
                    tender.value = value === "exact" ? total.toFixed(2) : (Math.ceil(total / Number(value)) * Number(value)).toFixed(2);
                    this.updateTender(root);
                });
            });

            const giftCheck = $("[data-gift-check]", root);
            if (giftCheck) {
                giftCheck.addEventListener("click", () => {
                    const code = $("[data-gift-code]", root).value.trim().toUpperCase();
                    const result = $("[data-gift-result]", root);
                    const balance = CONFIG.demoGiftCards[code];
                    if (balance === undefined) {
                        result.innerHTML = `<span class="text-danger-app"><i class="bi bi-x-circle me-1"></i>Gift card not found. Demo codes: GC-1000-2026, GC-9999-2026.</span>`;
                        return;
                    }
                    const enough = balance >= Cart.totals().total;
                    result.innerHTML = `<span class="${enough ? "text-success-app" : "text-warning-app"}"><i class="bi bi-${enough ? "check-circle" : "exclamation-triangle"} me-1"></i>Balance ${formatMoney(balance)}${enough ? " — sufficient for this sale." : " — not enough. Use split payment."}</span>`;
                });
            }

            const complete = $("[data-pay-complete]", root);
            if (complete) {
                complete.addEventListener("click", () => this.complete(root, complete));
            }

            delegate("click", "[data-new-sale]", (event, button) => {
                const modal = button.closest(".modal");
                if (modal) {
                    bootstrap.Modal.getOrCreateInstance(modal).hide();
                }
                if (button.dataset.newSale) {
                    window.location.href = button.dataset.newSale;
                }
            });

            const modal = root.closest(".modal");
            if (modal) {
                modal.addEventListener("show.bs.modal", () => this.reset(root));
            } else {
                this.reset(root);
                document.addEventListener("cart:change", () => this.updateTender(root));
            }
        },

        /** Validate the selected tender and finish the demo sale. */
        complete(root, button) {
            const totals = Cart.totals();
            const method = ($("input[name='payMethod']:checked", root) || {}).value || "cash";

            if (!Cart.state.items.length || totals.total <= 0) {
                showToast("Nothing to charge", "The cart is empty.", "warning");
                return;
            }

            let tendered = totals.total;
            let methodLabel = "Card (simulated terminal)";

            if (method === "cash") {
                tendered = parseFloat($("[data-tender]", root).value) || 0;
                if (tendered < totals.total) {
                    showToast("Insufficient cash", `Tendered amount must be at least ${formatMoney(totals.total)}.`, "danger");
                    $("[data-tender]", root).focus();
                    return;
                }
                methodLabel = "Cash";
            }

            if (method === "mobile") {
                methodLabel = "Mobile payment (demo QR)";
            }

            if (method === "gift") {
                const code = $("[data-gift-code]", root).value.trim().toUpperCase();
                const balance = CONFIG.demoGiftCards[code];
                if (balance === undefined) {
                    showToast("Gift card required", "Enter a valid demo gift card code and check its balance.", "danger");
                    return;
                }
                if (balance < totals.total) {
                    showToast("Balance too low", `This card holds ${formatMoney(balance)}. Use split payment instead.`, "danger");
                    return;
                }
                methodLabel = `Gift card ${code.slice(0, 7)}…`;
            }

            if (method === "split") {
                const cashPart = parseFloat($("[data-split-cash]", root).value) || 0;
                if (cashPart <= 0 || cashPart >= totals.total) {
                    showToast("Check split amounts", `Cash portion must be between ${formatMoney(0.01)} and ${formatMoney(totals.total - 0.01)}.`, "danger");
                    return;
                }
                methodLabel = `Split · Cash ${formatMoney(cashPart)} + Card ${formatMoney(totals.total - cashPart)}`;
            }

            // Simulate terminal approval time.
            const original = button.innerHTML;
            button.disabled = true;
            button.innerHTML = `<span class="spinner-border spinner-border-sm" aria-hidden="true"></span> Processing…`;

            setTimeout(() => {
                const sale = finalizeSale(methodLabel, tendered);
                button.disabled = false;
                button.innerHTML = original;

                $$("[data-pay-step]", root).forEach((step) => step.classList.toggle("d-none", step.dataset.payStep !== "success"));
                $$("[data-sale-summary]", root).forEach((node) => {
                    node.textContent = `${sale.receiptNo} · ${formatMoney(sale.total)} · ${sale.method}`;
                });
                $$("[data-sale-change]", root).forEach((node) => {
                    node.textContent = sale.change > 0 ? `Give ${formatMoney(sale.change)} change` : "No change due";
                });
                $$("[data-receipt]", root).forEach((node) => {
                    node.innerHTML = buildReceiptHtml(sale);
                });
            }, 900);
        }
    };

    /**
     * Turn the cart into a completed sale: record it, deduct stock, award
     * loyalty points and start a fresh cart.
     */
    function finalizeSale(methodLabel, tendered) {
        const totals = Cart.totals();
        const customer = Cart.customer();
        const branch = STORES.find((s) => s.id === store.get("store", "S01")) || STORES[0];
        const now = new Date();

        const sale = {
            receiptNo: `RCP-${now.getFullYear()}-${String(Math.floor(Math.random() * 900000) + 100000)}`,
            orderNo: Cart.state.orderNo,
            date: now.toLocaleString(CONFIG.locale, { dateStyle: "medium", timeStyle: "short" }),
            store: branch,
            cashier: "Emily Carter",
            register: "REG-02",
            customer: customer ? customer.name : "Walk-in customer",
            items: Cart.state.items.map((line) => {
                const p = getProduct(line.id);
                return { name: p.name, sku: p.sku, qty: line.qty, price: p.price };
            }),
            discountLabel: Cart.state.discount ? Cart.state.discount.label : "",
            subtotal: totals.subtotal,
            discount: totals.discount,
            taxRate: totals.taxRate,
            tax: totals.tax,
            total: totals.total,
            method: methodLabel,
            tendered: round2(tendered),
            change: round2(Math.max(0, tendered - totals.total)),
            points: customer ? Math.floor(totals.total) : 0
        };

        const stock = store.get("stock", {});
        Cart.state.items.forEach((line) => {
            stock[line.id] = Cart.stockFor(line.id) - line.qty;
        });
        store.set("stock", stock);
        store.set("lastSale", sale);

        const history = store.get("salesLog", []);
        history.unshift({ receiptNo: sale.receiptNo, total: sale.total, method: sale.method, date: sale.date, customer: sale.customer });
        store.set("salesLog", history.slice(0, 20));

        Cart.clear();
        return sale;
    }


    /* ========================================================================
       10. RECEIPT PREVIEW AND PRINTING
       ======================================================================== */

    /** A fixed example sale for when no checkout has happened yet. */
    function demoSale() {
        return {
            receiptNo: "RCP-2026-418207",
            orderNo: "ORD-55187",
            date: "Nov 17, 2026, 2:41 PM",
            store: STORES[0],
            cashier: "Emily Carter",
            register: "REG-02",
            customer: "Olivia Bennett",
            items: [
                { name: "Aurora Wireless Headphones", sku: "ELC-AWH-001", qty: 1, price: 129 },
                { name: "Highland Roast Coffee 1kg", sku: "GRC-HRC-201", qty: 2, price: 18.5 },
                { name: "Stoneware Coffee Mug", sku: "HOM-SCM-401", qty: 2, price: 14 }
            ],
            discountLabel: "SAVE10 · 10% off storewide",
            subtotal: 194,
            discount: 19.4,
            taxRate: 8.5,
            tax: 14.84,
            total: 189.44,
            method: "Card (simulated terminal)",
            tendered: 189.44,
            change: 0,
            points: 189
        };
    }

    /**
     * Build the printable receipt markup for a sale.
     * @param {Object} sale
     * @returns {string}
     */
    function buildReceiptHtml(sale) {
        const lines = sale.items.map((item) => `
            <div class="receipt-line is-item"><span>${escapeHtml(item.name)}</span><span>${formatMoney(item.price * item.qty)}</span></div>
            <div class="receipt-line"><span class="muted">${item.qty} × ${formatMoney(item.price)} · ${item.sku}</span></div>`).join("");

        return `
            <div class="receipt">
                <div class="receipt-head">
                    <img src="assets/images/logo-mark.svg" alt="" width="34" height="34" class="mb-2">
                    <div class="receipt-store">Tillora · ${escapeHtml(sale.store.name)}</div>
                    <div>${escapeHtml(sale.store.address)}</div>
                    <div>Tel (555) 010-0000 · tillora.example</div>
                </div>
                <hr>
                <div class="receipt-line"><span>Receipt</span><span>${sale.receiptNo}</span></div>
                <div class="receipt-line"><span>Date</span><span>${escapeHtml(sale.date)}</span></div>
                <div class="receipt-line"><span>Cashier</span><span>${escapeHtml(sale.cashier)} · ${sale.register}</span></div>
                <div class="receipt-line"><span>Customer</span><span>${escapeHtml(sale.customer)}</span></div>
                <hr>
                ${lines}
                <hr>
                <div class="receipt-line"><span>Subtotal</span><span>${formatMoney(sale.subtotal)}</span></div>
                ${sale.discount ? `<div class="receipt-line"><span>Discount<br><span class="muted">${escapeHtml(sale.discountLabel)}</span></span><span>−${formatMoney(sale.discount)}</span></div>` : ""}
                <div class="receipt-line"><span>Tax (${sale.taxRate}%)</span><span>${formatMoney(sale.tax)}</span></div>
                <hr>
                <div class="receipt-line is-total"><span>TOTAL</span><span>${formatMoney(sale.total)}</span></div>
                <div class="receipt-line"><span>Paid by</span><span>${escapeHtml(sale.method)}</span></div>
                ${sale.change ? `<div class="receipt-line"><span>Tendered</span><span>${formatMoney(sale.tendered)}</span></div><div class="receipt-line"><span>Change</span><span>${formatMoney(sale.change)}</span></div>` : ""}
                ${sale.points ? `<div class="receipt-line"><span>Loyalty points earned</span><span>+${sale.points}</span></div>` : ""}
                <hr>
                <div class="text-center">${escapeHtml(CONFIG.receiptFooter)}<br>Returns accepted within 30 days with receipt.</div>
                <div class="receipt-barcode" aria-hidden="true"></div>
                <div class="text-center mt-1">${sale.receiptNo}</div>
                <div class="text-center muted mt-2" style="font-size: 0.65rem;">DEMO RECEIPT — NOT A REAL TRANSACTION</div>
            </div>`;
    }

    /** Copy a receipt into the print area and open the browser print dialog. */
    function printReceipt(receiptEl) {
        if (!receiptEl) {
            showToast("Nothing to print", "Complete a sale or open a receipt first.", "warning");
            return;
        }
        let area = $("#receiptPrintArea");
        if (!area) {
            area = document.createElement("div");
            area.id = "receiptPrintArea";
            document.body.appendChild(area);
        }
        area.innerHTML = receiptEl.outerHTML;
        document.body.classList.add("is-printing-receipt");
        const cleanup = () => {
            document.body.classList.remove("is-printing-receipt");
            window.removeEventListener("afterprint", cleanup);
        };
        window.addEventListener("afterprint", cleanup);
        window.print();
        setTimeout(cleanup, 1500);
    }

    function initReceipts() {
        $$("[data-receipt='last']").forEach((node) => {
            const sale = store.get("lastSale", null) || demoSale();
            node.innerHTML = buildReceiptHtml(sale);
            $$("[data-receipt-meta]").forEach((meta) => {
                meta.textContent = store.get("lastSale", null)
                    ? `Showing your most recent demo sale (${sale.receiptNo}).`
                    : "No checkout yet in this browser — showing a sample receipt.";
            });
        });

        delegate("click", "[data-print-receipt]", (event, button) => {
            const scope = button.closest("[data-payment], .modal, main") || document;
            printReceipt($(".receipt", scope) || $(".receipt"));
        });

        delegate("change", "[data-receipt-width]", (event, select) => {
            $$(".receipt").forEach((r) => {
                r.style.maxWidth = select.value === "58" ? "260px" : "360px";
            });
        });
    }


    /* ========================================================================
       11. INVENTORY ACTIONS
       Stock adjustment and transfer modals update the visible table rows.
       ======================================================================== */

    function fillProductSelect(select) {
        if (!select || select.options.length > 1) {
            return;
        }
        select.innerHTML = `<option value="">Select a product…</option>` + CATALOG.map((p) =>
            `<option value="${p.id}">${escapeHtml(p.name)} (${p.sku})</option>`).join("");
    }

    function initStockAdjustments() {
        const modal = $("#adjustStockModal");
        const form = $("#adjustStockForm");
        if (!modal || !form) {
            return;
        }
        const productSelect = $("#adjProduct");
        fillProductSelect(productSelect);

        const currentLabel = $("[data-adj-current]");
        const updateCurrent = () => {
            if (!currentLabel) {
                return;
            }
            currentLabel.textContent = productSelect.value ? `${Cart.stockFor(productSelect.value)} units currently on hand` : "Choose a product to see current stock";
        };
        productSelect.addEventListener("change", updateCurrent);

        delegate("click", "[data-adjust-product]", (event, button) => {
            productSelect.value = button.dataset.adjustProduct;
            updateCurrent();
            bootstrap.Modal.getOrCreateInstance(modal).show();
        });

        modal.addEventListener("show.bs.modal", updateCurrent);

        form.addEventListener("submit", (event) => {
            event.preventDefault();
            form.classList.add("was-validated");
            if (!form.checkValidity()) {
                return;
            }

            const id = productSelect.value;
            const type = $("#adjType").value;
            const qty = parseInt($("#adjQty").value, 10);
            const current = Cart.stockFor(id);
            let next = current;

            if (type === "add") {
                next = current + qty;
            } else if (type === "remove") {
                if (qty > current) {
                    showToast("Not enough stock", `You can remove at most ${current} unit(s).`, "danger");
                    return;
                }
                next = current - qty;
            } else {
                next = qty;
            }

            const stock = store.get("stock", {});
            stock[id] = next;
            store.set("stock", stock);
            updateStockCells(id, next);

            const product = getProduct(id);
            const log = $("#adjustmentsTable");
            const tableRoot = log ? log.closest("[data-table]") : null;
            if (tableRoot && tableRegistry.get(tableRoot)) {
                const delta = next - current;
                tableRegistry.get(tableRoot).addRow(`
                    <tr data-type="${type}">
                        <td><span class="table-id">ADJ-${randomRef(5)}</span></td>
                        <td><div class="cell-product"><img class="product-thumb thumb-sm" src="${productImage(product.image)}" alt=""><div><span class="cell-title">${escapeHtml(product.name)}</span><span class="cell-sub">${product.sku}</span></div></div></td>
                        <td>${escapeHtml($("#adjReason").value)}</td>
                        <td class="table-num ${delta >= 0 ? "text-success-app" : "text-danger-app"} fw-semibold">${delta >= 0 ? "+" : ""}${delta}</td>
                        <td class="table-num">${current} → ${next}</td>
                        <td>Emily Carter</td>
                        <td data-value="9999">Just now</td>
                        <td><span class="status-badge status-success">Posted</span></td>
                    </tr>`);
            }

            form.reset();
            form.classList.remove("was-validated");
            bootstrap.Modal.getOrCreateInstance(modal).hide();
            showToast("Stock adjusted", `${product.name}: ${current} → ${next} units.`, "success");
        });
    }

    /** Update any stock cells/meters for a product on the current page. */
    function updateStockCells(id, qty) {
        const product = getProduct(id);
        $$(`[data-product-id="${id}"]`).forEach((row) => {
            const cell = $("[data-stock-cell]", row);
            if (cell) {
                cell.textContent = qty;
                cell.closest("td").dataset.value = qty;
            }
            const meter = $(".stock-meter", row);
            if (meter && product) {
                const pct = Math.min(100, Math.round((qty / (product.reorder * 4)) * 100));
                meter.classList.remove("is-ok", "is-low", "is-out");
                meter.classList.add(qty <= 0 ? "is-out" : qty <= product.reorder ? "is-low" : "is-ok");
                const bar = $(".progress-bar", meter);
                if (bar) {
                    bar.style.width = `${pct}%`;
                }
            }
        });
    }

    function initStockTransfers() {
        const modal = $("#transferStockModal");
        const form = $("#transferForm");
        if (!modal || !form) {
            return;
        }
        fillProductSelect($("#trProduct"));

        form.addEventListener("submit", (event) => {
            event.preventDefault();
            form.classList.add("was-validated");
            const from = $("#trFrom").value;
            const to = $("#trTo").value;
            const sameStore = from && to && from === to;
            $("#trTo").setCustomValidity(sameStore ? "Choose a different destination." : "");
            if (!form.checkValidity()) {
                if (sameStore) {
                    showToast("Same store selected", "Source and destination stores must be different.", "danger");
                }
                return;
            }
            const product = getProduct($("#trProduct").value);
            const qty = parseInt($("#trQty").value, 10);
            const available = Cart.stockFor(product.id);
            if (qty > available) {
                showToast("Not enough stock", `${from} has ${available} unit(s) of ${product.name}.`, "danger");
                return;
            }

            const table = $("#transfersTable");
            const root = table ? table.closest("[data-table]") : null;
            if (root && tableRegistry.get(root)) {
                tableRegistry.get(root).addRow(`
                    <tr data-status="requested">
                        <td><a class="table-id" href="#">TRF-${randomRef(5)}</a></td>
                        <td>${escapeHtml(from)}</td>
                        <td>${escapeHtml(to)}</td>
                        <td><div class="cell-product"><img class="product-thumb thumb-sm" src="${productImage(product.image)}" alt=""><div><span class="cell-title">${escapeHtml(product.name)}</span><span class="cell-sub">${product.sku}</span></div></div></td>
                        <td class="table-num">${qty}</td>
                        <td data-value="9999">Just now</td>
                        <td>${escapeHtml($("#trDate").value || "Next delivery run")}</td>
                        <td><span class="status-badge status-info">Requested</span></td>
                    </tr>`);
            }

            form.reset();
            form.classList.remove("was-validated");
            bootstrap.Modal.getOrCreateInstance(modal).hide();
            showToast("Transfer requested", `${qty} × ${product.name} from ${from} to ${to}.`, "success");
        });
    }

    function initReorderButtons() {
        delegate("click", "[data-reorder]", (event, button) => {
            const product = getProduct(button.dataset.reorder);
            button.disabled = true;
            button.innerHTML = `<i class="bi bi-check2"></i>Added to PO`;
            showToast("Added to draft purchase order", product ? `${product.name} · suggested qty ${product.reorder * 3}` : "", "success");
        });
    }


    /* ========================================================================
       12. FORMS AND VALIDATION
       ======================================================================== */

    function initForms() {
        // Generic Bootstrap validation with a success toast.
        $$("form[data-validate]").forEach((form) => {
            form.setAttribute("novalidate", "");
            form.addEventListener("submit", (event) => {
                event.preventDefault();
                form.classList.add("was-validated");

                if (!form.checkValidity()) {
                    const firstInvalid = $(":invalid", form);
                    if (firstInvalid) {
                        firstInvalid.focus();
                    }
                    showToast("Please check the form", "Some required fields are missing or invalid.", "danger");
                    return;
                }

                const submit = $("[type='submit']", form) || document.querySelector(`[form='${form.id}']`);
                const original = submit ? submit.innerHTML : "";
                if (submit) {
                    submit.disabled = true;
                    submit.innerHTML = `<span class="spinner-border spinner-border-sm" aria-hidden="true"></span> Saving…`;
                }

                setTimeout(() => {
                    if (submit) {
                        submit.disabled = false;
                        submit.innerHTML = original;
                    }
                    showToast(form.dataset.successTitle || "Saved", form.dataset.success || "Your changes were saved (demo).", "success");

                    const modal = form.closest(".modal");
                    if (modal) {
                        bootstrap.Modal.getOrCreateInstance(modal).hide();
                    }
                    if (form.hasAttribute("data-reset")) {
                        form.reset();
                        form.classList.remove("was-validated");
                    }
                    if (form.dataset.redirect) {
                        setTimeout(() => {
                            window.location.href = form.dataset.redirect;
                        }, 700);
                    }
                }, 650);
            });
        });

        // Show / hide password fields.
        delegate("click", "[data-toggle-password]", (event, button) => {
            const input = $(button.dataset.togglePassword);
            if (!input) {
                return;
            }
            const show = input.type === "password";
            input.type = show ? "text" : "password";
            button.innerHTML = `<i class="bi bi-${show ? "eye-slash" : "eye"}"></i>`;
            button.setAttribute("aria-label", show ? "Hide password" : "Show password");
        });

        // Image drop zones with local preview (files never leave the browser).
        $$("[data-dropzone]").forEach((zone) => {
            const input = $("input[type='file']", zone.parentNode);
            const preview = $(zone.dataset.dropzone);
            const handleFiles = (files) => {
                Array.from(files).filter((f) => f.type.startsWith("image/")).slice(0, 6).forEach((file) => {
                    const reader = new FileReader();
                    reader.onload = () => {
                        if (preview) {
                            const img = document.createElement("img");
                            img.src = reader.result;
                            img.alt = file.name;
                            preview.appendChild(img);
                        }
                    };
                    reader.readAsDataURL(file);
                });
            };
            zone.addEventListener("click", () => input && input.click());
            zone.addEventListener("keydown", (event) => {
                if ((event.key === "Enter" || event.key === " ") && input) {
                    event.preventDefault();
                    input.click();
                }
            });
            zone.addEventListener("dragover", (event) => {
                event.preventDefault();
                zone.classList.add("is-dragover");
            });
            zone.addEventListener("dragleave", () => zone.classList.remove("is-dragover"));
            zone.addEventListener("drop", (event) => {
                event.preventDefault();
                zone.classList.remove("is-dragover");
                handleFiles(event.dataTransfer.files);
            });
            if (input) {
                input.addEventListener("change", () => handleFiles(input.files));
            }
        });

        // Character counters.
        $$("[data-char-count]").forEach((field) => {
            const counter = $(field.dataset.charCount);
            const max = field.getAttribute("maxlength");
            const update = () => {
                if (counter) {
                    counter.textContent = `${field.value.length}/${max}`;
                }
            };
            field.addEventListener("input", update);
            update();
        });

        // Generic "copy to clipboard" buttons.
        delegate("click", "[data-copy]", async (event, button) => {
            const text = button.dataset.copy;
            try {
                await navigator.clipboard.writeText(text);
            } catch (error) {
                /* Clipboard API may be blocked on file:// — still confirm the action. */
            }
            const label = text.length > 40 ? "Code copied to clipboard." : `“${escapeHtml(text)}” copied to clipboard.`;
            showToast("Copied", label, "success", 1500);
        });

        // Any element with data-toast gives immediate feedback for simulated actions.
        delegate("click", "[data-toast]", (event, el) => {
            if (el.tagName === "A" && el.getAttribute("href") === "#") {
                event.preventDefault();
            }
            showToast(el.dataset.toastTitle || "Done", el.dataset.toast, el.dataset.toastTone || "success");
        });

        // Reset everything the demo stores in LocalStorage (cart, stock, sales, held orders).
        delegate("click", "[data-reset-demo]", async () => {
            const ok = await confirmDialog({
                title: "Reset demo data?",
                message: "Clears the cart, held orders, demo sales and stock changes saved in this browser. Appearance settings are kept.",
                confirmText: "Reset data",
                tone: "danger"
            });
            if (ok) {
                ["cart", "stock", "held", "lastSale", "salesLog", "registerOpen", "taxRate", "posView"].forEach((key) => store.remove(key));
                showToast("Demo data reset", "Reloading with fresh sample data…", "success");
                setTimeout(() => window.location.reload(), 800);
            }
        });

        // Inline selects that save immediately (e.g. user role on users-roles.html).
        delegate("change", "[data-toast-change]", (event, select) => {
            showToast("Updated", `${select.getAttribute("aria-label") || "Value"} set to ${select.value} (demo).`, "success", 1800);
        });

        // Status switches inside tables (discounts, users, promotions).
        delegate("change", "[data-toggle-status]", (event, toggle) => {
            const row = toggle.closest("tr, .card");
            const badge = row ? $("[data-status-badge]", row) : null;
            const on = toggle.checked;
            if (badge) {
                badge.className = `status-badge status-${on ? "success" : "neutral"}`;
                badge.textContent = on ? "Active" : "Paused";
                badge.setAttribute("data-status-badge", "");
            }
            if (row && row.dataset.status !== undefined) {
                row.dataset.status = on ? "active" : "paused";
            }
            showToast(on ? "Activated" : "Paused", toggle.dataset.toggleStatus, on ? "success" : "info", 1600);
        });

        // Confirm-then-act buttons, e.g. delete a row.
        delegate("click", "[data-confirm]", async (event, button) => {
            event.preventDefault();
            const ok = await confirmDialog({
                title: button.dataset.confirm,
                message: button.dataset.confirmText || "This action is part of the demo and can be undone by reloading the page.",
                confirmText: button.dataset.confirmButton || "Confirm",
                tone: button.dataset.confirmTone || "danger"
            });
            if (!ok) {
                return;
            }
            const action = button.dataset.confirmAction;
            if (action === "remove-row") {
                const row = button.closest("tr");
                const root = button.closest("[data-table]");
                const table = root ? tableRegistry.get(root) : null;
                if (table) {
                    table.removeRow(row);
                } else if (row) {
                    row.remove();
                }
            } else if (action === "remove-card") {
                const card = button.closest("[class*='col-']") || button.closest(".card");
                if (card) {
                    card.remove();
                }
            } else if (action === "link" && button.getAttribute("href")) {
                window.location.href = button.getAttribute("href");
                return;
            }
            showToast(button.dataset.confirmDone || "Done", button.dataset.confirmDoneText || "The action was completed (demo).", "success");
        });
    }

    /* ---------- Line-item builder (manual sale + purchase order) ---------- */

    function initLineBuilders() {
        $$("[data-line-builder]").forEach((root) => {
            const priceField = root.dataset.lineBuilder === "cost" ? "cost" : "price";
            const select = $("[data-line-product]", root);
            const qtyInput = $("[data-line-qty]", root);
            const body = $("[data-line-body]", root);
            const taxRate = parseFloat(root.dataset.taxRate || "0");
            const lines = new Map();

            fillProductSelect(select);

            const render = () => {
                if (!lines.size) {
                    body.innerHTML = `<tr class="table-empty-row"><td colspan="5"><i class="bi bi-list-ul d-block fs-3 mb-2"></i><strong class="d-block text-heading">No line items yet</strong>Choose a product above and click “Add line”.</td></tr>`;
                } else {
                    body.innerHTML = Array.from(lines.entries()).map(([id, qty]) => {
                        const p = getProduct(id);
                        const unit = p[priceField];
                        return `
                            <tr>
                                <td><div class="cell-product"><img class="product-thumb thumb-sm" src="${productImage(p.image)}" alt=""><div><span class="cell-title">${escapeHtml(p.name)}</span><span class="cell-sub">${p.sku}</span></div></div></td>
                                <td class="table-num">${formatMoney(unit)}</td>
                                <td style="width: 110px;"><input type="number" class="form-control form-control-sm" min="1" value="${qty}" data-line-edit="${id}" aria-label="Quantity"></td>
                                <td class="table-num fw-semibold">${formatMoney(unit * qty)}</td>
                                <td class="col-actions"><button type="button" class="btn btn-ghost btn-icon btn-sm" data-line-remove="${id}" aria-label="Remove line"><i class="bi bi-x-lg"></i></button></td>
                            </tr>`;
                    }).join("");
                }

                const subtotal = Array.from(lines.entries()).reduce((s, [id, qty]) => s + getProduct(id)[priceField] * qty, 0);
                const shipping = parseFloat(($("[data-line-shipping]", root) || {}).value) || 0;
                const discount = parseFloat(($("[data-line-discount]", root) || {}).value) || 0;
                const tax = round2(Math.max(0, subtotal - discount) * taxRate / 100);
                const total = round2(Math.max(0, subtotal - discount) + tax + shipping);

                const set = (sel, val) => $$(sel, root).forEach((n) => {
                    n.textContent = val;
                });
                set("[data-line-subtotal]", formatMoney(subtotal));
                set("[data-line-tax]", formatMoney(tax));
                set("[data-line-total]", formatMoney(total));
                set("[data-line-count]", `${lines.size} line${lines.size === 1 ? "" : "s"}`);
            };

            $("[data-line-add]", root).addEventListener("click", () => {
                const id = select.value;
                const qty = parseInt(qtyInput.value, 10);
                if (!id) {
                    showToast("Choose a product", "Select a product before adding a line.", "warning");
                    select.focus();
                    return;
                }
                if (Number.isNaN(qty) || qty < 1) {
                    showToast("Invalid quantity", "Quantity must be at least 1.", "warning");
                    qtyInput.focus();
                    return;
                }
                lines.set(id, (lines.get(id) || 0) + qty);
                qtyInput.value = 1;
                render();
            });

            root.addEventListener("click", (event) => {
                const remove = event.target.closest("[data-line-remove]");
                if (remove) {
                    lines.delete(remove.dataset.lineRemove);
                    render();
                }
            });

            root.addEventListener("change", (event) => {
                if (event.target.matches("[data-line-edit]")) {
                    const qty = parseInt(event.target.value, 10);
                    if (Number.isNaN(qty) || qty < 1) {
                        showToast("Invalid quantity", "Quantity must be at least 1.", "warning");
                    } else {
                        lines.set(event.target.dataset.lineEdit, qty);
                    }
                    render();
                }
            });

            root.addEventListener("input", (event) => {
                if (event.target.matches("[data-line-shipping], [data-line-discount]")) {
                    render();
                }
            });

            // Seed with suggestions so the page never looks empty.
            (root.dataset.seed || "").split(",").filter(Boolean).forEach((pair) => {
                const [id, qty] = pair.split(":");
                if (getProduct(id)) {
                    lines.set(id, parseInt(qty, 10) || 1);
                }
            });
            render();

            const form = root.closest("form");
            if (form) {
                form.addEventListener("submit", (event) => {
                    if (!lines.size) {
                        event.preventDefault();
                        event.stopImmediatePropagation();
                        showToast("Add line items", "An order needs at least one product.", "warning");
                    }
                }, true);
            }
        });
    }

    /* ---------- Login and PIN pad ---------- */

    function initLogin() {
        const dots = $("[data-pin-dots]");
        if (!dots) {
            return;
        }
        let pin = "";
        const render = () => {
            $$("span", dots).forEach((dot, i) => dot.classList.toggle("filled", i < pin.length));
        };

        delegate("click", "[data-pin-key]", (event, key) => {
            const value = key.dataset.pinKey;
            if (value === "clear") {
                pin = "";
            } else if (value === "back") {
                pin = pin.slice(0, -1);
            } else if (pin.length < 4) {
                pin += value;
            }
            render();

            if (pin.length === 4) {
                if (pin === CONFIG.demoPin) {
                    showToast("Welcome back, Emily", "Register REG-02 unlocked.", "success");
                    setTimeout(() => {
                        window.location.href = "pos.html";
                    }, 700);
                } else {
                    showToast("Incorrect PIN", "The demo cashier PIN is 1234.", "danger");
                    dots.animate([{ transform: "translateX(-6px)" }, { transform: "translateX(6px)" }, { transform: "translateX(0)" }], { duration: 240 });
                    pin = "";
                    setTimeout(render, 240);
                }
            }
        });
    }


    /* ========================================================================
       13. CHARTS
       All charts are declared here by name and drawn into any
       <canvas data-chart="name">. Colours come from the CSS theme tokens, so
       charts re-render automatically when the theme or accent changes.
       All values are fictional demo data.
       ======================================================================== */

    const ChartsModule = {
        instances: [],

        /** Current theme colours for charts. */
        palette() {
            const primary = cssVar("--app-primary") || "#4F46E5";
            return {
                primary,
                primarySoft: `rgba(${cssVar("--app-primary-rgb") || "79, 70, 229"}, 0.14)`,
                primaryFade: (ctx) => {
                    const { chart } = ctx;
                    if (!chart.chartArea) {
                        return "transparent";
                    }
                    const rgb = cssVar("--app-primary-rgb") || "79, 70, 229";
                    const gradient = chart.ctx.createLinearGradient(0, chart.chartArea.top, 0, chart.chartArea.bottom);
                    gradient.addColorStop(0, `rgba(${rgb}, 0.28)`);
                    gradient.addColorStop(1, `rgba(${rgb}, 0)`);
                    return gradient;
                },
                cyan: "#06B6D4",
                success: "#10B981",
                warning: "#F59E0B",
                danger: "#F43F5E",
                violet: "#8B5CF6",
                navy: document.documentElement.getAttribute("data-bs-theme") === "dark" ? "#93A1B8" : "#1E293B",
                slate: "#94A3B8",
                text: cssVar("--app-muted") || "#64748B",
                grid: cssVar("--app-border") || "#E3E8F0",
                surface: cssVar("--app-surface") || "#FFFFFF",
                series: [primary, "#06B6D4", "#10B981", "#F59E0B", "#8B5CF6", "#F43F5E", "#64748B"]
            };
        },

        /** Labels for a date range key. */
        labelsFor(range) {
            const end = new Date(2026, 10, 17);
            if (range === "12m") {
                return ["Dec", "Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov"];
            }
            if (range === "90d") {
                return Array.from({ length: 13 }, (_, i) => `W${i + 34}`);
            }
            const days = range === "30d" ? 30 : 7;
            return Array.from({ length: days }, (_, i) => {
                const d = new Date(end);
                d.setDate(end.getDate() - (days - 1 - i));
                return days === 7
                    ? d.toLocaleDateString(CONFIG.locale, { weekday: "short" })
                    : d.toLocaleDateString(CONFIG.locale, { month: "short", day: "numeric" });
            });
        },

        /** Deterministic series that "feels" like retail data. */
        series(seed, length, base, spread, trend = 0) {
            const rand = seededRandom(seed);
            return Array.from({ length }, (_, i) => {
                const weekly = Math.sin((i / 7) * Math.PI * 2) * spread * 0.25;
                return Math.round(base + trend * i + weekly + (rand() - 0.5) * spread);
            });
        },

        scale(range) {
            return { "7d": 1, "30d": 1, "90d": 7, "12m": 30 }[range] || 1;
        },

        /** Common Chart.js options. */
        baseOptions(c, extra = {}) {
            return Object.assign({
                responsive: true,
                maintainAspectRatio: false,
                interaction: { mode: "index", intersect: false },
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: "rgba(11, 18, 38, 0.94)",
                        titleColor: "#fff",
                        titleFont: { weight: "600" },
                        bodyColor: "#CBD5E1",
                        borderColor: "rgba(255,255,255,0.1)",
                        borderWidth: 1,
                        padding: 12,
                        cornerRadius: 10,
                        boxPadding: 5,
                        usePointStyle: true,
                        caretSize: 6
                    }
                },
                scales: {
                    x: {
                        grid: { display: false },
                        border: { display: false },
                        ticks: { color: c.text, maxRotation: 0, autoSkipPadding: 12 }
                    },
                    y: {
                        grid: { color: c.grid, drawTicks: false },
                        border: { display: false },
                        ticks: { color: c.text, padding: 8 }
                    }
                }
            }, extra);
        },

        moneyTicks(c) {
            return {
                color: c.text,
                padding: 8,
                callback: (v) => {
                    const sign = v < 0 ? "−" : "";
                    const abs = Math.abs(v);
                    return abs >= 1000 ? `${sign}$${(abs / 1000).toFixed(abs % 1000 === 0 ? 0 : 1)}k` : `${sign}$${abs}`;
                }
            };
        },

        moneyTooltip() {
            return {
                callbacks: {
                    label: (ctx) => ` ${ctx.dataset.label}: ${formatMoney(ctx.parsed.y ?? ctx.parsed)}`
                }
            };
        },

        /** Doughnut chart helper. */
        doughnut(c, labels, data, colors, money = false) {
            return {
                type: "doughnut",
                data: { labels, datasets: [{ data, backgroundColor: colors, borderColor: c.surface, borderWidth: 3, borderRadius: 6, spacing: 2, hoverOffset: 6 }] },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: "74%",
                    radius: "94%",
                    plugins: {
                        legend: { position: "bottom", labels: { color: c.text, usePointStyle: true, pointStyle: "rectRounded", padding: 14, boxWidth: 8 } },
                        tooltip: {
                            backgroundColor: "#0F172A",
                            padding: 10,
                            cornerRadius: 8,
                            callbacks: {
                                label: (ctx) => {
                                    const total = ctx.dataset.data.reduce((a, b) => a + b, 0);
                                    const pct = ((ctx.parsed / total) * 100).toFixed(1);
                                    return ` ${ctx.label}: ${money ? formatMoney(ctx.parsed) : ctx.parsed.toLocaleString()} (${pct}%)`;
                                }
                            }
                        }
                    }
                }
            };
        },

        /** Chart catalogue: name → (palette, range, canvas) → Chart.js config. */
        definitions: {
            "revenue-trend"(c, range) {
                const labels = ChartsModule.labelsFor(range);
                const k = ChartsModule.scale(range);
                return {
                    type: "line",
                    data: {
                        labels,
                        datasets: [
                            { label: "This period", data: ChartsModule.series(11, labels.length, 14200 * k, 2600 * k, 60 * k), borderColor: c.primary, backgroundColor: c.primaryFade, fill: true, tension: 0.42, borderWidth: 2.5, pointRadius: 0, pointHoverRadius: 5, pointHoverBackgroundColor: c.primary, pointHoverBorderColor: "#fff", pointHoverBorderWidth: 2 },
                            { label: "Previous period", data: ChartsModule.series(23, labels.length, 12600 * k, 3800 * k, 20 * k), borderColor: c.slate, borderDash: [5, 5], fill: false, tension: 0.38, borderWidth: 2, pointRadius: 0, pointHoverRadius: 4 }
                        ]
                    },
                    options: ChartsModule.baseOptions(c, {
                        plugins: { legend: { display: false }, tooltip: Object.assign({}, ChartsModule.baseOptions(c).plugins.tooltip, ChartsModule.moneyTooltip()) },
                        scales: { x: ChartsModule.baseOptions(c).scales.x, y: Object.assign({}, ChartsModule.baseOptions(c).scales.y, { ticks: ChartsModule.moneyTicks(c) }) }
                    })
                };
            },

            "daily-sales"(c, range) {
                const labels = ChartsModule.labelsFor(range || "7d");
                const k = ChartsModule.scale(range);
                return {
                    type: "bar",
                    data: {
                        labels,
                        datasets: [
                            { label: "Revenue", data: ChartsModule.series(31, labels.length, 13800 * k, 5200 * k), backgroundColor: c.primary, borderRadius: 6, maxBarThickness: 28 },
                            { label: "Gross profit", data: ChartsModule.series(37, labels.length, 5400 * k, 1900 * k), backgroundColor: c.cyan, borderRadius: 6, maxBarThickness: 28 }
                        ]
                    },
                    options: ChartsModule.baseOptions(c, {
                        plugins: { legend: { display: false }, tooltip: Object.assign({}, ChartsModule.baseOptions(c).plugins.tooltip, ChartsModule.moneyTooltip()) },
                        scales: { x: ChartsModule.baseOptions(c).scales.x, y: Object.assign({}, ChartsModule.baseOptions(c).scales.y, { ticks: ChartsModule.moneyTicks(c) }) }
                    })
                };
            },

            "monthly-sales"(c) {
                const labels = ChartsModule.labelsFor("12m");
                const revenue = [318, 284, 296, 331, 347, 362, 355, 371, 389, 402, 418, 482].map((v) => v * 1000);
                const profit = revenue.map((v, i) => Math.round(v * (0.36 + (i % 3) * 0.012)));
                return {
                    type: "bar",
                    data: {
                        labels,
                        datasets: [
                            { type: "bar", label: "Revenue", data: revenue, backgroundColor: c.primary, borderRadius: 6, maxBarThickness: 30, order: 2 },
                            { type: "line", label: "Gross profit", data: profit, borderColor: c.cyan, backgroundColor: c.cyan, tension: 0.35, borderWidth: 2.5, pointRadius: 3, order: 1 }
                        ]
                    },
                    options: ChartsModule.baseOptions(c, {
                        plugins: { legend: { display: false }, tooltip: Object.assign({}, ChartsModule.baseOptions(c).plugins.tooltip, ChartsModule.moneyTooltip()) },
                        scales: { x: ChartsModule.baseOptions(c).scales.x, y: Object.assign({}, ChartsModule.baseOptions(c).scales.y, { ticks: ChartsModule.moneyTicks(c) }) }
                    })
                };
            },

            "hourly-sales"(c) {
                const labels = ["8a", "9a", "10a", "11a", "12p", "1p", "2p", "3p", "4p", "5p", "6p", "7p", "8p"];
                const data = [420, 980, 1460, 1890, 2620, 2410, 1980, 1760, 2050, 2780, 3120, 2240, 1150];
                return {
                    type: "bar",
                    data: { labels, datasets: [{ label: "Sales", data, backgroundColor: data.map((v) => (v > 2500 ? c.primary : c.primarySoft)), hoverBackgroundColor: c.primary, borderRadius: 6, maxBarThickness: 26 }] },
                    options: ChartsModule.baseOptions(c, {
                        plugins: { legend: { display: false }, tooltip: Object.assign({}, ChartsModule.baseOptions(c).plugins.tooltip, ChartsModule.moneyTooltip()) },
                        scales: { x: ChartsModule.baseOptions(c).scales.x, y: Object.assign({}, ChartsModule.baseOptions(c).scales.y, { ticks: ChartsModule.moneyTicks(c) }) }
                    })
                };
            },

            "sales-by-channel"(c) {
                return ChartsModule.doughnut(c, ["In-store", "Click & collect", "Home delivery", "Marketplace"], [58, 19, 15, 8], [c.primary, c.cyan, c.success, c.warning]);
            },

            "payment-methods"(c) {
                return ChartsModule.doughnut(c, ["Card", "Mobile pay", "Cash", "Gift card", "Split"], [46, 24, 18, 7, 5], [c.primary, c.cyan, c.success, c.violet, c.warning]);
            },

            "category-sales"(c) {
                return ChartsModule.doughnut(c, Object.values(CATEGORY_LABELS), [148200, 96400, 61800, 48700, 42100, 35600], c.series.slice(0, 6), true);
            },

            "stock-status"(c) {
                const counts = CATALOG.reduce((acc, p) => {
                    const s = Cart.stockFor(p.id);
                    if (s <= 0) {
                        acc[2] += 1;
                    } else if (s <= p.reorder) {
                        acc[1] += 1;
                    } else {
                        acc[0] += 1;
                    }
                    return acc;
                }, [0, 0, 0]);
                return ChartsModule.doughnut(c, ["In stock", "Low stock", "Out of stock"], counts, [c.success, c.warning, c.danger]);
            },

            "top-products"(c) {
                const top = [...CATALOG].sort((a, b) => hashString(b.id) % 900 + b.price * 2 - (hashString(a.id) % 900 + a.price * 2)).slice(0, 7);
                return {
                    type: "bar",
                    data: { labels: top.map((p) => p.name.length > 24 ? p.name.slice(0, 22) + "…" : p.name), datasets: [{ label: "Units sold", data: top.map((p, i) => 420 - i * 46 + (hashString(p.sku) % 30)), backgroundColor: c.primary, borderRadius: 6, maxBarThickness: 18 }] },
                    options: ChartsModule.baseOptions(c, {
                        indexAxis: "y",
                        scales: {
                            x: { grid: { color: c.grid }, border: { display: false }, ticks: { color: c.text } },
                            y: { grid: { display: false }, border: { display: false }, ticks: { color: c.text } }
                        }
                    })
                };
            },

            "profit-trend"(c, range) {
                const labels = ChartsModule.labelsFor(range || "12m");
                const k = ChartsModule.scale(range || "12m");
                const profit = ChartsModule.series(53, labels.length, 4800 * k, 1500 * k, 40 * k);
                const margin = ChartsModule.series(59, labels.length, 37, 6).map((v) => Math.max(28, Math.min(46, v)));
                return {
                    type: "bar",
                    data: {
                        labels,
                        datasets: [
                            { type: "bar", label: "Gross profit", data: profit, backgroundColor: c.primarySoft, hoverBackgroundColor: c.primary, borderRadius: 6, yAxisID: "y", maxBarThickness: 26 },
                            { type: "line", label: "Margin %", data: margin, borderColor: c.success, backgroundColor: c.success, tension: 0.35, borderWidth: 2.5, pointRadius: 2, yAxisID: "y1" }
                        ]
                    },
                    options: ChartsModule.baseOptions(c, {
                        plugins: {
                            legend: { display: false },
                            tooltip: Object.assign({}, ChartsModule.baseOptions(c).plugins.tooltip, {
                                callbacks: { label: (ctx) => (ctx.dataset.yAxisID === "y1" ? ` Margin: ${ctx.parsed.y}%` : ` Gross profit: ${formatMoney(ctx.parsed.y)}`) }
                            })
                        },
                        scales: {
                            x: ChartsModule.baseOptions(c).scales.x,
                            y: Object.assign({}, ChartsModule.baseOptions(c).scales.y, { ticks: ChartsModule.moneyTicks(c) }),
                            y1: { position: "right", min: 0, max: 60, grid: { display: false }, border: { display: false }, ticks: { color: c.text, callback: (v) => `${v}%` } }
                        }
                    })
                };
            },

            "margin-by-category"(c) {
                return {
                    type: "bar",
                    data: { labels: Object.values(CATEGORY_LABELS), datasets: [{ label: "Margin %", data: [31.4, 54.2, 48.9, 61.7, 57.3, 59.8], backgroundColor: c.series.slice(0, 6), borderRadius: 6, maxBarThickness: 36 }] },
                    options: ChartsModule.baseOptions(c, {
                        plugins: { legend: { display: false }, tooltip: Object.assign({}, ChartsModule.baseOptions(c).plugins.tooltip, { callbacks: { label: (ctx) => ` Margin: ${ctx.parsed.y}%` } }) },
                        scales: { x: ChartsModule.baseOptions(c).scales.x, y: Object.assign({}, ChartsModule.baseOptions(c).scales.y, { ticks: { color: c.text, callback: (v) => `${v}%` } }) }
                    })
                };
            },

            "inventory-value"(c) {
                const byCat = Object.keys(CATEGORY_LABELS).map((key) => round2(CATALOG.filter((p) => p.category === key).reduce((s, p) => s + p.cost * Cart.stockFor(p.id), 0)));
                const retail = Object.keys(CATEGORY_LABELS).map((key) => round2(CATALOG.filter((p) => p.category === key).reduce((s, p) => s + p.price * Cart.stockFor(p.id), 0)));
                return {
                    type: "bar",
                    data: {
                        labels: Object.values(CATEGORY_LABELS),
                        datasets: [
                            { label: "At cost", data: byCat, backgroundColor: c.primary, borderRadius: 6, maxBarThickness: 26 },
                            { label: "At retail", data: retail, backgroundColor: c.cyan, borderRadius: 6, maxBarThickness: 26 }
                        ]
                    },
                    options: ChartsModule.baseOptions(c, {
                        plugins: { legend: { display: false }, tooltip: Object.assign({}, ChartsModule.baseOptions(c).plugins.tooltip, ChartsModule.moneyTooltip()) },
                        scales: { x: ChartsModule.baseOptions(c).scales.x, y: Object.assign({}, ChartsModule.baseOptions(c).scales.y, { ticks: ChartsModule.moneyTicks(c) }) }
                    })
                };
            },

            "stock-turnover"(c) {
                return {
                    type: "line",
                    data: {
                        labels: ChartsModule.labelsFor("12m"),
                        datasets: [
                            { label: "Turnover ratio", data: [3.1, 2.8, 2.9, 3.3, 3.5, 3.4, 3.6, 3.8, 3.7, 4.0, 4.2, 4.6], borderColor: c.primary, backgroundColor: c.primaryFade, fill: true, tension: 0.4, borderWidth: 2.5, pointRadius: 3 },
                            { label: "Days of inventory", data: [118, 130, 126, 111, 104, 107, 101, 96, 99, 91, 87, 79].map((d) => round2(d / 30)), borderColor: c.warning, borderDash: [5, 5], tension: 0.35, borderWidth: 2, pointRadius: 0 }
                        ]
                    },
                    options: ChartsModule.baseOptions(c, {
                        plugins: {
                            legend: { display: false },
                            tooltip: Object.assign({}, ChartsModule.baseOptions(c).plugins.tooltip, {
                                callbacks: { label: (ctx) => (ctx.datasetIndex === 0 ? ` Turnover: ${ctx.parsed.y}×` : ` Days on hand: ${Math.round(ctx.parsed.y * 30)}`) }
                            })
                        }
                    })
                };
            },

            "store-comparison"(c) {
                return {
                    type: "bar",
                    data: {
                        labels: STORES.map((s) => s.name),
                        datasets: [
                            { label: "Revenue", data: [184620, 142380, 96240, 58910], backgroundColor: c.primary, borderRadius: 6, maxBarThickness: 34 },
                            { label: "Target", data: [175000, 150000, 90000, 62000], backgroundColor: c.grid, borderRadius: 6, maxBarThickness: 34 }
                        ]
                    },
                    options: ChartsModule.baseOptions(c, {
                        plugins: { legend: { display: false }, tooltip: Object.assign({}, ChartsModule.baseOptions(c).plugins.tooltip, ChartsModule.moneyTooltip()) },
                        scales: { x: ChartsModule.baseOptions(c).scales.x, y: Object.assign({}, ChartsModule.baseOptions(c).scales.y, { ticks: ChartsModule.moneyTicks(c) }) }
                    })
                };
            },

            "store-trend"(c, range) {
                const labels = ChartsModule.labelsFor(range || "30d");
                const k = ChartsModule.scale(range || "30d");
                return {
                    type: "line",
                    data: {
                        labels,
                        datasets: STORES.map((s, i) => ({
                            label: s.name,
                            data: ChartsModule.series(70 + i, labels.length, [6100, 4700, 3200, 1950][i] * k, [1800, 1500, 1000, 700][i] * k, 8 * k),
                            borderColor: c.series[i],
                            backgroundColor: c.series[i],
                            tension: 0.35,
                            borderWidth: 2,
                            pointRadius: 0,
                            pointHoverRadius: 4
                        }))
                    },
                    options: ChartsModule.baseOptions(c, {
                        plugins: { legend: { display: true, position: "bottom", labels: { color: c.text, usePointStyle: true, boxWidth: 8 } }, tooltip: Object.assign({}, ChartsModule.baseOptions(c).plugins.tooltip, ChartsModule.moneyTooltip()) },
                        scales: { x: ChartsModule.baseOptions(c).scales.x, y: Object.assign({}, ChartsModule.baseOptions(c).scales.y, { ticks: ChartsModule.moneyTicks(c) }) }
                    })
                };
            },

            "customer-growth"(c) {
                return {
                    type: "bar",
                    data: {
                        labels: ChartsModule.labelsFor("12m"),
                        datasets: [
                            { label: "New customers", data: [212, 188, 204, 236, 251, 268, 244, 279, 301, 322, 348, 412], backgroundColor: c.primary, borderRadius: 6, stack: "c", maxBarThickness: 26 },
                            { label: "Returning", data: [610, 572, 598, 640, 662, 701, 688, 714, 752, 790, 826, 911], backgroundColor: c.cyan, borderRadius: 6, stack: "c", maxBarThickness: 26 }
                        ]
                    },
                    options: ChartsModule.baseOptions(c, { scales: { x: Object.assign({}, ChartsModule.baseOptions(c).scales.x, { stacked: true }), y: Object.assign({}, ChartsModule.baseOptions(c).scales.y, { stacked: true }) } })
                };
            },

            "return-rate"(c) {
                return {
                    type: "line",
                    data: {
                        labels: ChartsModule.labelsFor("12m"),
                        datasets: [
                            { label: "Return rate", data: [3.8, 4.4, 4.1, 3.6, 3.4, 3.5, 3.2, 3.0, 3.1, 2.9, 2.7, 3.3], borderColor: c.danger, backgroundColor: "rgba(220, 38, 38, 0.08)", fill: true, tension: 0.35, borderWidth: 2.5, pointRadius: 3 }
                        ]
                    },
                    options: ChartsModule.baseOptions(c, {
                        plugins: { legend: { display: false }, tooltip: Object.assign({}, ChartsModule.baseOptions(c).plugins.tooltip, { callbacks: { label: (ctx) => ` Return rate: ${ctx.parsed.y}%` } }) },
                        scales: { x: ChartsModule.baseOptions(c).scales.x, y: Object.assign({}, ChartsModule.baseOptions(c).scales.y, { ticks: { color: c.text, callback: (v) => `${v}%` } }) }
                    })
                };
            },

            "returns-by-reason"(c) {
                return ChartsModule.doughnut(c, ["Wrong size", "Damaged", "Changed mind", "Not as described", "Other"], [38, 21, 19, 14, 8], [c.primary, c.danger, c.cyan, c.warning, c.slate]);
            },

            "loyalty-points"(c) {
                return {
                    type: "bar",
                    data: {
                        labels: ChartsModule.labelsFor("12m"),
                        datasets: [
                            { label: "Points issued", data: ChartsModule.series(81, 12, 48000, 9000, 900), backgroundColor: c.primary, borderRadius: 6, maxBarThickness: 22 },
                            { label: "Points redeemed", data: ChartsModule.series(83, 12, 29000, 7000, 700), backgroundColor: c.warning, borderRadius: 6, maxBarThickness: 22 }
                        ]
                    },
                    options: ChartsModule.baseOptions(c)
                };
            },

            "tier-mix"(c) {
                return ChartsModule.doughnut(c, ["Bronze", "Silver", "Gold", "Platinum"], [5820, 2940, 1210, 286], ["#B45309", c.slate, "#EAB308", c.primary]);
            },

            "segment-size"(c) {
                return ChartsModule.doughnut(c, ["VIP Regulars", "Tech Enthusiasts", "Beauty Club", "Weekend Shoppers", "New Customers", "At-risk"], [486, 1240, 1835, 2610, 3120, 965], c.series.slice(0, 6));
            },

            "employee-sales"(c) {
                return {
                    type: "bar",
                    data: {
                        labels: ["Emily C.", "Ryan M.", "Tomás R.", "Lucas B.", "Owen P.", "Grace L."],
                        datasets: [{ label: "Sales this month", data: [26900, 21450, 17880, 18320, 15360, 12940], backgroundColor: c.series.slice(0, 6), borderRadius: 6, maxBarThickness: 36 }]
                    },
                    options: ChartsModule.baseOptions(c, {
                        plugins: { legend: { display: false }, tooltip: Object.assign({}, ChartsModule.baseOptions(c).plugins.tooltip, ChartsModule.moneyTooltip()) },
                        scales: { x: ChartsModule.baseOptions(c).scales.x, y: Object.assign({}, ChartsModule.baseOptions(c).scales.y, { ticks: ChartsModule.moneyTicks(c) }) }
                    })
                };
            },

            "employee-activity"(c) {
                return {
                    type: "line",
                    data: {
                        labels: ChartsModule.labelsFor("30d"),
                        datasets: [{ label: "Sales", data: ChartsModule.series(91, 30, 920, 520, 6), borderColor: c.primary, backgroundColor: c.primaryFade, fill: true, tension: 0.4, borderWidth: 2.5, pointRadius: 0 }]
                    },
                    options: ChartsModule.baseOptions(c, {
                        plugins: { legend: { display: false }, tooltip: Object.assign({}, ChartsModule.baseOptions(c).plugins.tooltip, ChartsModule.moneyTooltip()) },
                        scales: { x: ChartsModule.baseOptions(c).scales.x, y: Object.assign({}, ChartsModule.baseOptions(c).scales.y, { ticks: ChartsModule.moneyTicks(c) }) }
                    })
                };
            },

            "supplier-spend"(c) {
                return {
                    type: "bar",
                    data: {
                        labels: ChartsModule.labelsFor("12m"),
                        datasets: [{ label: "Spend", data: ChartsModule.series(101, 12, 7800, 3200, 120), backgroundColor: c.primary, borderRadius: 6, maxBarThickness: 26 }]
                    },
                    options: ChartsModule.baseOptions(c, {
                        plugins: { legend: { display: false }, tooltip: Object.assign({}, ChartsModule.baseOptions(c).plugins.tooltip, ChartsModule.moneyTooltip()) },
                        scales: { x: ChartsModule.baseOptions(c).scales.x, y: Object.assign({}, ChartsModule.baseOptions(c).scales.y, { ticks: ChartsModule.moneyTicks(c) }) }
                    })
                };
            },

            "purchase-by-supplier"(c) {
                return ChartsModule.doughnut(c, ["Brightline Mobile", "Keystone Computing", "Northwind Audio", "Loom & Thread", "Greenfield Pantry", "Others"], [92650, 61430, 48200, 38720, 27460, 55830], c.series.slice(0, 6), true);
            },

            "customer-spend"(c) {
                return {
                    type: "line",
                    data: {
                        labels: ChartsModule.labelsFor("12m"),
                        datasets: [{ label: "Monthly spend", data: [210, 145, 320, 180, 260, 410, 290, 380, 330, 455, 390, 520], borderColor: c.primary, backgroundColor: c.primaryFade, fill: true, tension: 0.4, borderWidth: 2.5, pointRadius: 3 }]
                    },
                    options: ChartsModule.baseOptions(c, {
                        plugins: { legend: { display: false }, tooltip: Object.assign({}, ChartsModule.baseOptions(c).plugins.tooltip, ChartsModule.moneyTooltip()) },
                        scales: { x: ChartsModule.baseOptions(c).scales.x, y: Object.assign({}, ChartsModule.baseOptions(c).scales.y, { ticks: ChartsModule.moneyTicks(c) }) }
                    })
                };
            },

            "product-sales"(c, range) {
                const labels = ChartsModule.labelsFor(range || "30d");
                return {
                    type: "line",
                    data: {
                        labels,
                        datasets: [{ label: "Units sold", data: ChartsModule.series(111, labels.length, 14, 9).map((v) => Math.max(1, v)), borderColor: c.primary, backgroundColor: c.primaryFade, fill: true, tension: 0.4, borderWidth: 2.5, pointRadius: 0 }]
                    },
                    options: ChartsModule.baseOptions(c)
                };
            },

            "cash-flow"(c) {
                return {
                    type: "bar",
                    data: {
                        labels: ["8a", "9a", "10a", "11a", "12p", "1p", "2p", "3p"],
                        datasets: [
                            { label: "Cash in", data: [180, 340, 420, 510, 690, 610, 480, 390], backgroundColor: c.success, borderRadius: 6, maxBarThickness: 22 },
                            { label: "Cash out", data: [0, -40, 0, -120, 0, -60, -200, 0], backgroundColor: c.danger, borderRadius: 6, maxBarThickness: 22 }
                        ]
                    },
                    options: ChartsModule.baseOptions(c, {
                        plugins: { legend: { display: false }, tooltip: Object.assign({}, ChartsModule.baseOptions(c).plugins.tooltip, ChartsModule.moneyTooltip()) },
                        scales: { x: Object.assign({}, ChartsModule.baseOptions(c).scales.x, { stacked: true }), y: Object.assign({}, ChartsModule.baseOptions(c).scales.y, { stacked: true, ticks: ChartsModule.moneyTicks(c) }) }
                    })
                };
            },

            "promo-performance"(c) {
                return {
                    type: "bar",
                    data: {
                        labels: ["Winter Warm-Up", "Back to School", "Beauty Bundle", "Pantry Restock", "Holiday Preview"],
                        datasets: [
                            { label: "Attributed revenue", data: [48200, 63100, 21400, 15800, 38900], backgroundColor: c.primary, borderRadius: 6, maxBarThickness: 30 },
                            { label: "Discount cost", data: [6100, 9400, 3200, 1900, 5200], backgroundColor: c.warning, borderRadius: 6, maxBarThickness: 30 }
                        ]
                    },
                    options: ChartsModule.baseOptions(c, {
                        plugins: { legend: { display: false }, tooltip: Object.assign({}, ChartsModule.baseOptions(c).plugins.tooltip, ChartsModule.moneyTooltip()) },
                        scales: { x: ChartsModule.baseOptions(c).scales.x, y: Object.assign({}, ChartsModule.baseOptions(c).scales.y, { ticks: ChartsModule.moneyTicks(c) }) }
                    })
                };
            },

            "coupon-redemptions"(c) {
                return {
                    type: "line",
                    data: {
                        labels: ChartsModule.labelsFor("30d"),
                        datasets: [{ label: "Redemptions", data: ChartsModule.series(121, 30, 64, 40, 1.2), borderColor: c.violet, backgroundColor: "rgba(124, 58, 237, 0.1)", fill: true, tension: 0.35, borderWidth: 2.5, pointRadius: 0 }]
                    },
                    options: ChartsModule.baseOptions(c)
                };
            },

            "basket-size"(c) {
                return {
                    type: "line",
                    data: {
                        labels: ChartsModule.labelsFor("12m"),
                        datasets: [
                            { label: "Avg basket value", data: [41.2, 39.8, 40.5, 42.7, 43.9, 44.1, 43.2, 45.6, 46.8, 47.3, 48.9, 52.4], borderColor: c.primary, tension: 0.35, borderWidth: 2.5, pointRadius: 3, yAxisID: "y" },
                            { label: "Items per basket", data: [2.4, 2.3, 2.3, 2.5, 2.6, 2.6, 2.5, 2.7, 2.8, 2.8, 2.9, 3.1], borderColor: c.cyan, borderDash: [5, 5], tension: 0.35, borderWidth: 2, pointRadius: 0, yAxisID: "y1" }
                        ]
                    },
                    options: ChartsModule.baseOptions(c, {
                        scales: {
                            x: ChartsModule.baseOptions(c).scales.x,
                            y: Object.assign({}, ChartsModule.baseOptions(c).scales.y, { ticks: { color: c.text, callback: (v) => `$${v}` } }),
                            y1: { position: "right", grid: { display: false }, border: { display: false }, ticks: { color: c.text } }
                        }
                    })
                };
            },

            /** Tiny sparkline for KPI cards: <canvas data-chart="spark" data-values="1,2,3"> */
            spark(c, range, canvas) {
                const values = (canvas.dataset.values || "").split(",").map(Number);
                const color = { success: c.success, danger: c.danger, warning: c.warning, cyan: c.cyan }[canvas.dataset.tone] || c.primary;
                return {
                    type: "line",
                    data: { labels: values.map((_, i) => i), datasets: [{ data: values, borderColor: color, borderWidth: 2, tension: 0.4, pointRadius: 0, fill: true, backgroundColor: (ctx) => {
                        const { chart } = ctx;
                        if (!chart.chartArea) {
                            return "transparent";
                        }
                        const gradient = chart.ctx.createLinearGradient(0, chart.chartArea.top, 0, chart.chartArea.bottom);
                        gradient.addColorStop(0, color + "33");
                        gradient.addColorStop(1, color + "00");
                        return gradient;
                    } }] },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: { legend: { display: false }, tooltip: { enabled: false } },
                        scales: { x: { display: false }, y: { display: false } },
                        elements: { line: { capBezierPoints: true } }
                    }
                };
            }
        },

        /** Draw (or redraw) every chart on the page. */
        renderAll() {
            if (typeof window.Chart === "undefined") {
                return;
            }
            const c = this.palette();
            Chart.defaults.font.family = getComputedStyle(document.body).fontFamily;
            Chart.defaults.elements.bar.borderSkipped = false;
            Chart.defaults.font.size = 12;
            Chart.defaults.color = c.text;

            this.destroyAll();
            $$("canvas[data-chart]").forEach((canvas) => {
                const factory = this.definitions[canvas.dataset.chart];
                if (!factory) {
                    return;
                }
                const config = factory(c, canvas.dataset.range || "30d", canvas);
                if (canvas.dataset.legend === "none" && config.options && config.options.plugins) {
                    config.options.plugins.legend = { display: false };
                }
                canvas.setAttribute("role", "img");
                if (!canvas.getAttribute("aria-label")) {
                    canvas.setAttribute("aria-label", `${canvas.dataset.chart.replace(/-/g, " ")} chart (demo data)`);
                }
                this.instances.push(new Chart(canvas, config));
            });
        },

        destroyAll() {
            this.instances.forEach((chart) => chart.destroy());
            this.instances = [];
        },

        /** Re-render after theme changes (debounced so slider drags stay smooth). */
        refresh: debounce(() => ChartsModule.renderAll(), 80),

        /** Find a chart instance by its canvas id. */
        byId(id) {
            return this.instances.find((chart) => chart.canvas.id === id) || null;
        }
    };

    /** Date-range buttons and custom range inputs. */
    function initRangeFilters() {
        delegate("click", "[data-set-range]", (event, button) => {
            const group = button.closest("[data-range-group]");
            if (!group) {
                return;
            }
            $$("[data-set-range]", group).forEach((b) => b.classList.toggle("active", b === button));
            const scope = (group.dataset.rangeGroup && $(group.dataset.rangeGroup)) || document;
            $$("canvas[data-chart][data-range]", scope).forEach((canvas) => {
                canvas.dataset.range = button.dataset.setRange;
            });
            ChartsModule.renderAll();
        });

        delegate("click", "[data-range-apply]", (event, button) => {
            const bar = button.closest(".range-bar");
            const from = $("[data-date-from]", bar);
            const to = $("[data-date-to]", bar);
            if (!from.value || !to.value) {
                showToast("Choose both dates", "Pick a start and an end date.", "warning");
                return;
            }
            const days = (new Date(to.value) - new Date(from.value)) / 86400000;
            if (days < 0) {
                showToast("Invalid range", "The end date must be after the start date.", "danger");
                return;
            }
            const range = days <= 10 ? "7d" : days <= 45 ? "30d" : days <= 120 ? "90d" : "12m";
            $$("canvas[data-chart][data-range]").forEach((canvas) => {
                canvas.dataset.range = range;
            });
            ChartsModule.renderAll();
            showToast("Range applied", `${from.value} → ${to.value} (demo data regenerated).`, "info");
        });
    }


    /* ========================================================================
       14. CSV EXPORT
       ======================================================================== */

    /** Quote a CSV value. */
    function csvCell(value) {
        const text = String(value).replace(/\s+/g, " ").trim();
        return /[",\n]/.test(text) ? `"${text.replace(/"/g, '""')}"` : text;
    }

    /** Trigger a file download from a string. */
    function downloadText(filename, text, mime = "text/csv;charset=utf-8") {
        const blob = new Blob(["﻿" + text], { type: mime });
        const url = URL.createObjectURL(blob);
        const link = document.createElement("a");
        link.href = url;
        link.download = filename;
        document.body.appendChild(link);
        link.click();
        link.remove();
        setTimeout(() => URL.revokeObjectURL(url), 500);
    }

    /**
     * Export a table to CSV. Exports every row that matches the current
     * search/filters (not only the visible page). Checkbox and action columns
     * are skipped automatically.
     * @param {HTMLTableElement} table
     * @param {string} filename
     */
    function exportTableCsv(table, filename) {
        const headCells = Array.from(table.tHead.rows[0].cells);
        const keep = headCells.map((th) => !th.classList.contains("col-check") && !th.classList.contains("col-actions"));
        const header = headCells.filter((_, i) => keep[i]).map((th) => csvCell(th.textContent));

        const root = table.closest("[data-table]");
        const instance = root ? tableRegistry.get(root) : null;
        const rows = instance ? instance.filtered : Array.from(table.tBodies[0].rows).filter((r) => !r.classList.contains("table-empty-row"));

        const body = rows.map((row) => Array.from(row.cells)
            .filter((_, i) => keep[i])
            .map((cell) => csvCell(cell.dataset.export ?? cell.textContent))
            .join(","));

        downloadText(filename, [header.join(","), ...body].join("\n"));
        showToast("Export ready", `${rows.length} row(s) saved to ${filename}.`, "success");
    }

    function initCsvExport() {
        delegate("click", "[data-export-csv]", (event, button) => {
            const target = button.dataset.exportCsv;
            const table = target ? $(target) : $("table", button.closest("[data-table], .card, main"));
            if (!table) {
                showToast("Nothing to export", "No table was found on this page.", "warning");
                return;
            }
            const name = button.dataset.filename || `${document.body.dataset.page || "export"}-${new Date().toISOString().slice(0, 10)}.csv`;
            exportTableCsv(table, name);
        });

        delegate("click", "[data-export-chart]", (event, button) => {
            const chart = ChartsModule.byId(button.dataset.exportChart);
            if (!chart) {
                showToast("Chart unavailable", "The chart has not been drawn yet.", "warning");
                return;
            }
            const header = ["Label", ...chart.data.datasets.map((d) => d.label || "Value")];
            const rows = chart.data.labels.map((label, i) => [label, ...chart.data.datasets.map((d) => d.data[i])].map(csvCell).join(","));
            const name = `${button.dataset.exportChart}-${new Date().toISOString().slice(0, 10)}.csv`;
            downloadText(name, [header.map(csvCell).join(","), ...rows].join("\n"));
            showToast("Export ready", `Chart data saved to ${name}.`, "success");
        });
    }


    /* ========================================================================
       15. MODAL AND TOAST HELPERS
       ======================================================================== */

    /**
     * Show a toast notification.
     * @param {string} title
     * @param {string} [text]
     * @param {"success"|"danger"|"warning"|"info"} [tone="success"]
     * @param {number} [duration=3200]
     */
    function showToast(title, text = "", tone = "success", duration = 3200) {
        let stack = $(".toast-stack");
        if (!stack) {
            stack = document.createElement("div");
            stack.className = "toast-stack";
            stack.setAttribute("aria-live", "polite");
            stack.setAttribute("aria-atomic", "false");
            document.body.appendChild(stack);
        }

        const icons = {
            success: ["bi-check-circle-fill", "tone-success"],
            danger: ["bi-x-octagon-fill", "tone-danger"],
            warning: ["bi-exclamation-triangle-fill", "tone-warning"],
            info: ["bi-info-circle-fill", "tone-primary"]
        };
        const [icon, toneClass] = icons[tone] || icons.info;

        const toast = document.createElement("div");
        toast.className = "toast-app";
        toast.setAttribute("role", tone === "danger" ? "alert" : "status");
        toast.innerHTML = `
            <span class="icon-box icon-sm ${toneClass}"><i class="bi ${icon}"></i></span>
            <div class="min-w-0">
                <div class="toast-title">${escapeHtml(title)}</div>
                ${text ? `<div class="toast-text">${text}</div>` : ""}
            </div>
            <button type="button" class="btn-close" aria-label="Dismiss"></button>`;

        const dismiss = () => {
            toast.classList.add("is-leaving");
            setTimeout(() => toast.remove(), 200);
        };
        $(".btn-close", toast).addEventListener("click", dismiss);
        stack.appendChild(toast);

        // Keep the stack short.
        while (stack.children.length > 4) {
            stack.firstElementChild.remove();
        }
        setTimeout(dismiss, duration);
    }

    /**
     * Promise-based confirmation dialog built on a Bootstrap modal.
     * @param {Object} options
     * @returns {Promise<boolean>}
     */
    function confirmDialog({ title, message, confirmText = "Confirm", tone = "danger" }) {
        return new Promise((resolve) => {
            let modalEl = $("#appConfirmModal");
            if (!modalEl) {
                modalEl = document.createElement("div");
                modalEl.className = "modal fade";
                modalEl.id = "appConfirmModal";
                modalEl.tabIndex = -1;
                modalEl.setAttribute("aria-hidden", "true");
                modalEl.innerHTML = `
                    <div class="modal-dialog modal-dialog-centered" style="max-width: 420px;">
                        <div class="modal-content">
                            <div class="modal-body text-center pt-4">
                                <div class="confirm-icon"><i class="bi"></i></div>
                                <h2 class="modal-title h5 mb-2" id="appConfirmTitle"></h2>
                                <p class="text-muted mb-0" data-confirm-message></p>
                            </div>
                            <div class="modal-footer justify-content-center">
                                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                                <button type="button" class="btn" data-confirm-ok></button>
                            </div>
                        </div>
                    </div>`;
                modalEl.setAttribute("aria-labelledby", "appConfirmTitle");
                document.body.appendChild(modalEl);
            }

            const icon = $(".confirm-icon", modalEl);
            icon.className = `confirm-icon tone-${tone === "danger" ? "danger" : "primary"}`;
            $("i", icon).className = `bi ${tone === "danger" ? "bi-exclamation-triangle" : "bi-question-circle"}`;
            $("#appConfirmTitle", modalEl).textContent = title;
            $("[data-confirm-message]", modalEl).textContent = message;
            const ok = $("[data-confirm-ok]", modalEl);
            ok.textContent = confirmText;
            ok.className = `btn ${tone === "danger" ? "btn-danger" : "btn-primary"}`;

            const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
            let confirmed = false;
            const onOk = () => {
                confirmed = true;
                modal.hide();
            };
            ok.addEventListener("click", onOk, { once: true });
            modalEl.addEventListener("hidden.bs.modal", () => {
                ok.removeEventListener("click", onOk);
                resolve(confirmed);
            }, { once: true });
            modal.show();
        });
    }


    /* ========================================================================
       16. PAGE-SPECIFIC INITIALIZATION
       Each function exits early when its page markup is missing.
       ======================================================================== */

    /* ---------- pos-product-search.html ---------- */
    function initProductLookup() {
        const results = $("#lookupResults");
        if (!results) {
            return;
        }
        const search = $("#lookupSearch");
        const category = $("#lookupCategory");
        const stockFilter = $("#lookupStock");
        const detail = $("#lookupDetail");
        let selectedId = "P1001";

        const renderDetail = () => {
            const p = getProduct(selectedId);
            if (!p || !detail) {
                return;
            }
            const stock = Cart.stockFor(p.id);
            const state = stock <= 0 ? "out" : stock <= p.reorder ? "low" : "in";
            detail.innerHTML = `
                <img class="product-gallery-main mb-3" src="${productImage(p.image)}" alt="${escapeHtml(p.name)}">
                <span class="status-badge status-primary no-dot mb-2">${CATEGORY_LABELS[p.category]}</span>
                <h2 class="h5 mb-1">${escapeHtml(p.name)}</h2>
                <div class="text-muted small mb-3 font-mono">${p.sku} · ${p.barcode}</div>
                <div class="d-flex align-items-end justify-content-between mb-3">
                    <div><div class="text-muted small">Price</div><div class="fs-3 fw-bold text-heading">${formatMoney(p.price)}</div></div>
                    <span class="stock-tag ${state}">${state === "out" ? "Out of stock" : `${stock} on hand`}</span>
                </div>
                <dl class="detail-list mb-3">
                    <dt>Reorder point</dt><dd>${p.reorder} units</dd>
                    <dt>Other stores</dt><dd>${(hashString(p.id) % 40) + 6} units</dd>
                    <dt>In this cart</dt><dd>${Cart.qtyOf(p.id)}</dd>
                </dl>
                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-primary flex-grow-1" data-pos-add="${p.id}" ${stock <= 0 ? "disabled" : ""}><i class="bi bi-cart-plus"></i>Add to cart</button>
                    <a class="btn btn-light" href="product-details.html?id=${p.id}"><i class="bi bi-box-arrow-up-right"></i>Details</a>
                </div>`;
        };

        const render = () => {
            const q = (search.value || "").trim().toLowerCase();
            const list = CATALOG.filter((p) => {
                const stock = Cart.stockFor(p.id);
                const state = stock <= 0 ? "out" : stock <= p.reorder ? "low" : "in";
                return (!q || `${p.name} ${p.sku} ${p.barcode}`.toLowerCase().includes(q))
                    && (!category.value || p.category === category.value)
                    && (!stockFilter.value || state === stockFilter.value);
            });

            const count = $("#lookupCount");
            if (count) {
                count.textContent = `${list.length} result${list.length === 1 ? "" : "s"}`;
            }

            results.innerHTML = list.length ? list.map((p) => {
                const stock = Cart.stockFor(p.id);
                const state = stock <= 0 ? "out" : stock <= p.reorder ? "low" : "in";
                return `
                    <tr class="${p.id === selectedId ? "is-selected" : ""} cursor-pointer" data-lookup-select="${p.id}">
                        <td><div class="cell-product"><img class="product-thumb" src="${productImage(p.image)}" alt=""><div><span class="cell-title">${escapeHtml(p.name)}</span><span class="cell-sub">${p.sku}</span></div></div></td>
                        <td>${CATEGORY_LABELS[p.category]}</td>
                        <td class="font-mono text-xs">${p.barcode}</td>
                        <td class="table-num fw-semibold">${formatMoney(p.price)}</td>
                        <td><span class="stock-tag ${state}">${state === "out" ? "Out" : stock}</span></td>
                        <td class="col-actions"><button type="button" class="btn btn-soft-primary btn-sm" data-pos-add="${p.id}" ${stock <= 0 ? "disabled" : ""}><i class="bi bi-plus-lg"></i>Add</button></td>
                    </tr>`;
            }).join("") : `<tr class="table-empty-row"><td colspan="6"><i class="bi bi-search d-block fs-3 mb-2"></i><strong class="d-block text-heading">No products match</strong>Check the spelling or clear the filters.</td></tr>`;
            renderDetail();
        };

        [search, category, stockFilter].forEach((el) => el.addEventListener("input", debounce(render, 100)));

        results.addEventListener("click", (event) => {
            const row = event.target.closest("[data-lookup-select]");
            if (row && !event.target.closest("button")) {
                selectedId = row.dataset.lookupSelect;
                render();
            }
        });

        // pos.html isn't loaded here, so handle [data-pos-add] locally.
        if (!$("#posGrid")) {
            delegate("click", "[data-pos-add]", (event, button) => {
                const p = getProduct(button.dataset.posAdd);
                if (Cart.add(button.dataset.posAdd)) {
                    showToast("Added to cart", `${p.name} · ${Cart.count()} item(s) in cart`, "success", 1500);
                }
            });
        }

        delegate("click", "[data-simulate-scan]", () => {
            const available = CATALOG.filter((p) => Cart.stockFor(p.id) > 0);
            const p = available[Math.floor(Math.random() * available.length)];
            search.value = p.barcode;
            selectedId = p.id;
            render();
            showToast("Barcode scanned", `${p.barcode} → ${p.name}`, "info", 1800);
        });

        document.addEventListener("cart:change", render);
        render();
    }

    /* ---------- pos-refunds.html ---------- */
    function initRefunds() {
        const form = $("#refundLookupForm");
        if (!form) {
            return;
        }
        const itemsBody = $("#refundItems");
        const totalEl = $("[data-refund-total]");
        const panel = $("#refundPanel");

        const itemsForReceipt = (ref) => {
            const rand = seededRandom(hashString(ref));
            const count = 2 + Math.floor(rand() * 3);
            const pool = [...CATALOG].sort(() => rand() - 0.5).slice(0, count);
            return pool.map((p) => ({ id: p.id, qty: 1 + Math.floor(rand() * 2) }));
        };

        const recalc = () => {
            let total = 0;
            $$("tr", itemsBody).forEach((row) => {
                const check = $("[data-refund-check]", row);
                const qty = $("[data-refund-qty]", row);
                if (check && check.checked) {
                    const max = parseInt(qty.max, 10);
                    let value = parseInt(qty.value, 10);
                    if (Number.isNaN(value) || value < 1) {
                        value = 1;
                    }
                    if (value > max) {
                        value = max;
                        showToast("Quantity capped", `Only ${max} unit(s) were purchased.`, "warning", 1600);
                    }
                    qty.value = value;
                    total += parseFloat(row.dataset.price) * value;
                }
                if (qty) {
                    qty.disabled = !(check && check.checked);
                }
            });
            const withTax = round2(total * (1 + CONFIG.defaultTaxRate / 100));
            totalEl.textContent = formatMoney(withTax);
            totalEl.dataset.amount = withTax;
            $("#refundSubmit").disabled = withTax <= 0;
        };

        const load = (ref) => {
            const items = itemsForReceipt(ref);
            $("[data-refund-ref]").textContent = ref;
            itemsBody.innerHTML = items.map((line) => {
                const p = getProduct(line.id);
                return `
                    <tr data-price="${p.price}">
                        <td class="col-check"><input class="form-check-input" type="checkbox" data-refund-check aria-label="Refund ${escapeHtml(p.name)}"></td>
                        <td><div class="cell-product"><img class="product-thumb" src="${productImage(p.image)}" alt=""><div><span class="cell-title">${escapeHtml(p.name)}</span><span class="cell-sub">${p.sku}</span></div></div></td>
                        <td class="text-center"><span class="count-pill">×${line.qty}</span></td>
                        <td class="table-num fw-semibold">${formatMoney(p.price)}</td>
                        <td class="text-center"><input type="number" class="form-control form-control-sm qty-field d-inline-block" min="1" max="${line.qty}" value="1" data-refund-qty disabled aria-label="Units to refund"></td>
                    </tr>`;
            }).join("");
            panel.classList.remove("d-none");
            recalc();
        };

        form.addEventListener("submit", (event) => {
            event.preventDefault();
            const ref = $("#refundReceiptNo").value.trim().toUpperCase();
            if (!/^(TRX|RCP)-[0-9A-Z-]{4,}$/.test(ref)) {
                showToast("Receipt not found", "Use a reference like TRX-48206 (see recent transactions).", "danger");
                return;
            }
            load(ref);
        });

        itemsBody.addEventListener("change", recalc);
        itemsBody.addEventListener("input", debounce(recalc, 250));

        delegate("click", "[data-refund-load]", (event, button) => {
            $("#refundReceiptNo").value = button.dataset.refundLoad;
            load(button.dataset.refundLoad);
            panel.scrollIntoView({ behavior: "smooth", block: "start" });
        });

        $("#refundSubmit").addEventListener("click", async () => {
            const reason = $("#refundReason").value;
            if (!reason) {
                showToast("Reason required", "Select a refund reason before continuing.", "warning");
                $("#refundReason").focus();
                return;
            }
            const amount = parseFloat(totalEl.dataset.amount || "0");
            const ok = await confirmDialog({
                title: `Refund ${formatMoney(amount)}?`,
                message: `The amount will be returned via ${$("#refundMethod").value}. Returned items go back to stock if marked resellable.`,
                confirmText: "Process refund",
                tone: "primary"
            });
            if (!ok) {
                return;
            }
            const table = $("#recentRefunds");
            const root = table ? table.closest("[data-table]") : null;
            if (root && tableRegistry.get(root)) {
                tableRegistry.get(root).addRow(`
                    <tr data-status="completed">
                        <td><span class="table-id">RFD-${randomRef(5)}</span></td>
                        <td>${$("[data-refund-ref]").textContent}</td>
                        <td>${escapeHtml(reason)}</td>
                        <td>${escapeHtml($("#refundMethod").value)}</td>
                        <td class="table-num fw-semibold">${formatMoney(amount)}</td>
                        <td data-value="9999">Just now</td>
                        <td><span class="status-badge status-success">Completed</span></td>
                    </tr>`);
            }
            panel.classList.add("d-none");
            form.reset();
            showToast("Refund processed", `${formatMoney(amount)} refunded (simulation — no money moved).`, "success");
        });

        load("TRX-48206");
    }

    /* ---------- cash-management.html ---------- */
    function initCashCount() {
        const inputs = $$("[data-denom]");
        if (!inputs.length) {
            return;
        }
        const totalEl = $("[data-count-total]");
        const varianceEl = $("[data-count-variance]");
        const expected = parseFloat(totalEl.dataset.expected || "0");

        const update = () => {
            const total = inputs.reduce((sum, input) => {
                const count = Math.max(0, parseInt(input.value, 10) || 0);
                return sum + count * parseFloat(input.dataset.denom);
            }, 0);
            totalEl.textContent = formatMoney(total);
            const variance = round2(total - expected);
            if (varianceEl) {
                const tone = Math.abs(variance) < 0.01 ? "success" : Math.abs(variance) <= 5 ? "warning" : "danger";
                varianceEl.className = `variance-pill status-${tone}`;
                varianceEl.textContent = `${variance >= 0 ? "+" : "−"}${formatMoney(Math.abs(variance))} variance`;
            }
        };
        inputs.forEach((input) => input.addEventListener("input", update));
        update();

        const movementForm = $("#cashMovementForm");
        if (movementForm) {
            movementForm.addEventListener("submit", (event) => {
                event.preventDefault();
                movementForm.classList.add("was-validated");
                if (!movementForm.checkValidity()) {
                    return;
                }
                const type = $("#cmType").value;
                const amount = parseFloat($("#cmAmount").value);
                const root = $("#cashMovements").closest("[data-table]");
                tableRegistry.get(root).addRow(`
                    <tr data-type="${type === "Cash in" ? "in" : "out"}">
                        <td data-value="9999">Just now</td>
                        <td><span class="status-badge ${type === "Cash in" ? "status-success" : "status-danger"}">${type}</span></td>
                        <td>${escapeHtml($("#cmReason").value)}</td>
                        <td>REG-02</td>
                        <td>Emily Carter</td>
                        <td class="table-num fw-semibold ${type === "Cash in" ? "text-success-app" : "text-danger-app"}">${type === "Cash in" ? "+" : "−"}${formatMoney(amount)}</td>
                    </tr>`);
                movementForm.reset();
                movementForm.classList.remove("was-validated");
                bootstrap.Modal.getOrCreateInstance(movementForm.closest(".modal")).hide();
                showToast("Cash movement recorded", `${type}: ${formatMoney(amount)}`, "success");
            });
        }
    }

    /* ---------- shift-management.html ---------- */
    function initShiftClose() {
        const form = $("#closeShiftForm");
        if (!form) {
            return;
        }
        const counted = $("#countedCash");
        const output = $("[data-shift-variance]");
        const expected = parseFloat(form.dataset.expected);

        const update = () => {
            const value = parseFloat(counted.value);
            if (Number.isNaN(value)) {
                output.className = "variance-pill status-neutral";
                output.textContent = "Enter the counted amount";
                return;
            }
            const variance = round2(value - expected);
            const tone = Math.abs(variance) < 0.01 ? "success" : Math.abs(variance) <= 5 ? "warning" : "danger";
            output.className = `variance-pill status-${tone}`;
            output.textContent = `${variance >= 0 ? "+" : "−"}${formatMoney(Math.abs(variance))} ${Math.abs(variance) < 0.01 ? "· Balanced" : variance > 0 ? "· Over" : "· Short"}`;
        };
        counted.addEventListener("input", update);
        update();

        form.addEventListener("submit", async (event) => {
            event.preventDefault();
            form.classList.add("was-validated");
            if (!form.checkValidity()) {
                return;
            }
            const variance = round2(parseFloat(counted.value) - expected);
            if (Math.abs(variance) > 5 && !$("#varianceNote").value.trim()) {
                $("#varianceNote").focus();
                showToast("Explain the variance", "Variances over $5 need a note for the manager.", "warning");
                return;
            }
            const ok = await confirmDialog({
                title: "Close register REG-02?",
                message: `Counted ${formatMoney(parseFloat(counted.value))} against ${formatMoney(expected)} expected. A Z-report will be generated.`,
                confirmText: "Close shift",
                tone: "primary"
            });
            if (!ok) {
                return;
            }
            store.set("registerOpen", false);
            updateRegisterPill(false);
            $$("[data-shift-state]").forEach((badge) => {
                badge.className = "status-badge status-neutral";
                badge.textContent = "Closed";
            });
            showToast("Shift closed", "Z-report Z-2026-1117 generated (demo).", "success");
        });

        delegate("click", "[data-open-register]", () => {
            store.set("registerOpen", true);
            updateRegisterPill(true);
            $$("[data-shift-state]").forEach((badge) => {
                badge.className = "status-badge status-success";
                badge.textContent = "Open";
            });
            showToast("Register opened", "REG-02 is ready to trade with a $200.00 float.", "success");
        });
    }

    /* ---------- registers-list.html ---------- */
    function initRegisterToggles() {
        delegate("click", "[data-register-toggle]", (event, button) => {
            const card = button.closest(".card");
            const badge = $("[data-status-badge]", card);
            const open = badge.textContent.trim() !== "Open";
            badge.className = `status-badge status-${open ? "success" : "neutral"}`;
            badge.textContent = open ? "Open" : "Closed";
            badge.setAttribute("data-status-badge", "");
            button.innerHTML = open ? `<i class="bi bi-lock"></i>Close` : `<i class="bi bi-unlock"></i>Open`;
            showToast(open ? "Register opened" : "Register closed", button.dataset.registerToggle, "success", 1600);
        });
    }

    /* ---------- loyalty-program.html ---------- */
    function initPointsCalculator() {
        const spend = $("#pointsSpend");
        if (!spend) {
            return;
        }
        const tier = $("#pointsTier");
        const out = $("[data-points-output]");
        const multipliers = { Bronze: 1, Silver: 1.25, Gold: 1.5, Platinum: 2 };
        const update = () => {
            const amount = Math.max(0, parseFloat(spend.value) || 0);
            const points = Math.floor(amount * multipliers[tier.value]);
            out.innerHTML = `<strong class="fs-4 text-heading">${points.toLocaleString()}</strong> <span class="text-muted">points · worth ${formatMoney(points / 100)} in rewards</span>`;
        };
        spend.addEventListener("input", update);
        tier.addEventListener("change", update);
        update();
    }

    /* ---------- coupons.html ---------- */
    function initCouponTools() {
        delegate("click", "[data-generate-code]", (event, button) => {
            const target = $(button.dataset.generateCode);
            if (target) {
                target.value = `${(target.dataset.prefix || "TLR")}-${randomRef(6)}`;
            }
        });
    }

    /* ---------- product-details / customer-details: read ?id= ---------- */
    function initDetailFromQuery() {
        const params = new URLSearchParams(window.location.search);
        const id = params.get("id");
        if (!id) {
            return;
        }
        if (document.body.dataset.page === "product-details") {
            const p = getProduct(id);
            if (!p) {
                return;
            }
            $$("[data-bind='product-name']").forEach((n) => {
                n.textContent = p.name;
            });
            $$("[data-bind='product-sku']").forEach((n) => {
                n.textContent = p.sku;
            });
            $$("[data-bind='product-barcode']").forEach((n) => {
                n.textContent = p.barcode;
            });
            $$("[data-bind='product-price']").forEach((n) => {
                n.textContent = formatMoney(p.price);
            });
            $$("[data-bind='product-cost']").forEach((n) => {
                n.textContent = formatMoney(p.cost);
            });
            $$("[data-bind='product-stock']").forEach((n) => {
                n.textContent = Cart.stockFor(p.id);
            });
            $$("[data-bind='product-category']").forEach((n) => {
                n.textContent = CATEGORY_LABELS[p.category];
            });
            $$("[data-bind='product-margin']").forEach((n) => {
                n.textContent = `${(((p.price - p.cost) / p.price) * 100).toFixed(1)}%`;
            });
            const main = $("#galleryMain");
            if (main) {
                main.src = productImage(p.image);
                main.alt = p.name;
            }
            const firstThumb = $("[data-gallery-thumb]");
            if (firstThumb) {
                firstThumb.dataset.galleryThumb = productImage(p.image);
                $("img", firstThumb).src = productImage(p.image);
            }
        }
        if (document.body.dataset.page === "customer-details") {
            const c = POS_CUSTOMERS.find((x) => x.id === id);
            if (!c) {
                return;
            }
            $$("[data-bind='customer-name']").forEach((n) => {
                n.textContent = c.name;
            });
            $$("[data-bind='customer-tier']").forEach((n) => {
                n.textContent = `${c.tier} member`;
            });
            $$("[data-bind='customer-points']").forEach((n) => {
                n.textContent = c.points.toLocaleString();
            });
            $$("[data-bind='customer-phone']").forEach((n) => {
                n.textContent = c.phone;
            });
        }
    }

    /* ---------- documentation/index.html: highlight the section in view ---------- */
    function initDocsToc() {
        const toc = $("#docToc");
        if (!toc) {
            return;
        }
        const links = $$("a.nav-link[href^='#']", toc);
        const sections = links.map((link) => $(link.getAttribute("href"))).filter(Boolean);

        const setActive = (id) => {
            links.forEach((link) => link.classList.toggle("active", link.getAttribute("href") === `#${id}`));
        };

        const update = () => {
            const offset = 140;
            const atBottom = window.innerHeight + window.scrollY >= document.documentElement.scrollHeight - 4;
            let current = sections[0];
            sections.forEach((section) => {
                const top = section.getBoundingClientRect().top;
                // At the very bottom, the last sections can never reach the top, so accept any in view.
                if (top - offset <= 0 || (atBottom && top < window.innerHeight * 0.6)) {
                    current = section;
                }
            });
            setActive(current.id);
        };

        // Highlight immediately when a link is clicked, then follow the scroll.
        links.forEach((link) => link.addEventListener("click", () => setActive(link.getAttribute("href").slice(1))));
        window.addEventListener("scroll", debounce(update, 60), { passive: true });
        update();
    }

    /* ---------- POS: keyboard shortcuts on the checkout screen ---------- */
    function initPosShortcuts() {
        if (document.body.dataset.page !== "pos") {
            return;
        }
        document.addEventListener("keydown", (event) => {
            if (event.key === "F2") {
                event.preventDefault();
                $("#posSearch").focus();
            }
            if (event.key === "F4") {
                event.preventDefault();
                $("#posBarcode").focus();
            }
            if (event.key === "F9") {
                event.preventDefault();
                const pay = $("[data-cart-action='pay']");
                if (pay) {
                    pay.click();
                }
            }
        });
    }


    /* ========================================================================
       17. APPLICATION STARTUP
       ======================================================================== */

    function start() {
        Cart.load();

        initThemeControls();
        initNavigation();
        initGlobalSearch();
        initNotifications();

        initTables();
        initCsvExport();
        initForms();

        initProductGallery();
        initMarginCalculator();
        initSkuGenerator();
        initVariantBuilder();
        initBulkPricing();

        PosCatalog.init();
        CartView.init();
        Payment.init();
        initHeldOrders();
        initReceipts();
        initPosShortcuts();

        initStockAdjustments();
        initStockTransfers();
        initReorderButtons();
        initLineBuilders();

        initProductLookup();
        initRefunds();
        initCashCount();
        initShiftClose();
        initRegisterToggles();
        initPointsCalculator();
        initCouponTools();
        initDetailFromQuery();
        initLogin();
        initDocsToc();

        initRangeFilters();
        ChartsModule.renderAll();

        // Enable Bootstrap tooltips wherever they are declared.
        if (window.bootstrap) {
            $$("[data-bs-toggle='tooltip']").forEach((el) => new bootstrap.Tooltip(el));
        }
    }

    if (document.readyState === "loading") {
        document.addEventListener("DOMContentLoaded", start);
    } else {
        start();
    }
})();
