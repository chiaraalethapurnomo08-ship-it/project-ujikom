document.addEventListener("DOMContentLoaded", function () {
    
    // 1. Menu Hamburger Responsive
    const mobileMenu = document.getElementById("mobileMenu");
    const navLinks = document.getElementById("navLinks");

    if (mobileMenu) {
        mobileMenu.addEventListener("click", function () {
            navLinks.classList.toggle("active");
            const icon = mobileMenu.querySelector("i");
            icon.classList.toggle("fa-bars");
            icon.classList.toggle("fa-times");
        });
    }

    // 2. Filter Kategori Halaman Produk
    const filterButtons = document.querySelectorAll(".filter-btn");
    const productItems = document.querySelectorAll(".product-item");

    filterButtons.forEach(button => {
        button.addEventListener("click", function () {
            filterButtons.forEach(btn => btn.classList.remove("active"));
            this.classList.add("active");

            const targetCategory = this.getAttribute("data-target");

            productItems.forEach(item => {
                const itemCategory = item.getAttribute("data-category");
                
                if (targetCategory === "all" || itemCategory === targetCategory) {
                    item.style.display = "block";
                } else {
                    item.style.display = "none";
                }
            });
        });
    });

    // 3. Integrasi Formulir Kontak ke WhatsApp
    const formKontak = document.getElementById("formKontak");
    if (formKontak) {
        formKontak.addEventListener("submit", function (e) {
            e.preventDefault(); 
            
            const nama = document.getElementById("nama").value;
            const pesan = document.getElementById("pesan").value;
            const nomorWA = "628123456789"; 
            
            const teksPesan = encodeURIComponent(`Halo TasLokal, saya ${nama}.\n\n${pesan}`);
            window.open(`https://wa.me/${nomorWA}?text=${teksPesan}`, '_blank');
        });
    }
});