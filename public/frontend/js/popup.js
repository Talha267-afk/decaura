document.addEventListener("DOMContentLoaded", function () {
    if (!window.productImages || !Array.isArray(window.productImages)) {
        console.error("Product images not loaded correctly!", window.productImages);
        return;
    }

    const products = window.productImages.map(img => ({ name: "Canvas", image: img }));

    const buyers = ["Saad Naeem", "Ali Ahmed", "Awais Amir", "Asad Shah", "Zain Nadeem"];

    function getRandomTimeAgo() {
        const minutes = Math.floor(Math.random() * 5) + 1;
        return `${minutes} min${minutes > 1 ? 's' : ''} ago`;
    }

    function showSalesPopup() {
        const popup = document.getElementById("salesPopup");
        const popupText = document.getElementById("salesPopupText");
        const popupImg = document.getElementById("salesPopupImg");
        const buyerName = document.getElementById("buyerName");
        const timeAgo = document.getElementById("timeAgo");

        const randomProduct = products[Math.floor(Math.random() * products.length)];
        const randomBuyer = buyers[Math.floor(Math.random() * buyers.length)];

        popupText.innerText = randomProduct.name;
        popupImg.src = randomProduct.image;
        buyerName.innerText = randomBuyer;
        timeAgo.innerText = getRandomTimeAgo();

        popup.style.display = "flex";
    }

    // Show new popup every 20 seconds
    setInterval(showSalesPopup, 60000);

    // Show first popup immediately
    showSalesPopup();

    // Close button functionality
    document.getElementById("closePopup").addEventListener("click", function () {
        document.getElementById("salesPopup").style.display = "none";
    });
});
