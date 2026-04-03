document.addEventListener('DOMContentLoaded', function() {
    //Funkcija za izracunavanje ukupne cene u korpi
    function calculateCartTotal() {
        let grandTotal = 0;
        document.querySelectorAll('.quantity-container').forEach(container => {
            const price = parseFloat(container.dataset.price);
            const qty = parseInt(container.querySelector('.qty-input').value) || 0;
            grandTotal += price * qty;
        });
        const allTotalDisplays = document.querySelectorAll('.total');
        allTotalDisplays.forEach(display => {
            display.innerText = grandTotal.toLocaleString('sr-RS') + ' RSD';
        });
    }

    // Sortiranje proizvoda koriscenjem fetcha

    const sort = document.querySelector('#sortSelect');
    if (sort) {
        sort.addEventListener('change', function() {
            const filterForm = document.querySelector('#filterForm');
            const formData = new FormData(filterForm);
            const queryString = new URLSearchParams(formData).toString();
            const productsMenu = document.querySelector('#productsMenu');
            const baseUrl = window.location.href.split('?')[0];

            productsMenu.style.opacity = '0.5';

            fetch(`${baseUrl}?${queryString}`, {
                method: 'GET',
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            })
                .then(res => res.json())
                .then(data => {
                    productsMenu.innerHTML = data.html;
                    productsMenu.style.opacity = '1';
                    window.history.pushState(null, null, '?' + queryString);
                })
                .catch(err => {
                    console.error("Greška pri sortiranju:", err);
                    productsMenu.style.opacity = '1';
                });
        });
    }

    // Pretraga proizvoda koriscenjem fetcha

    const searchInput = document.querySelector('#searchInput');
    const clearSearch = document.querySelector('#clearSearch');

    if (clearSearch) {
        clearSearch.addEventListener('click', function() {
            searchInput.value = '';
            searchInput.dispatchEvent(new Event('change'));
        });
    }

    if (searchInput) {
        searchInput.addEventListener('change', function() {
            const searchTerm = searchInput.value;
            const params = new URLSearchParams({ search: searchTerm });
            const productsMenu = document.querySelector('#productsMenu');

            productsMenu.style.opacity = '0.5';

            fetch(`${window.location.pathname}?${params.toString()}`, {
                method: 'GET',
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            })
                .then(res => res.json())
                .then(data => {
                    productsMenu.innerHTML = data.html;
                    productsMenu.style.opacity = '1';
                    window.history.pushState(null, null, `?${params.toString()}`);
                })
                .catch(err => {
                    console.error("Greška pretrage:", err);
                    productsMenu.style.opacity = '1';
                });
        });
    }

    // Dodavanje u korpu koriscenjem fetcha

    document.addEventListener('click', function(e) {
        const btn = e.target.closest('.add-to-cart');
        if (!btn) return;
        e.preventDefault();
        const productId = btn.id;

        fetch(`/cart/${productId}`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            }
        })
            .then(res => res.json())
            .then(data => {
                if (data.status === 'success') {
                    const messageBox = document.getElementById("msg");
                    const messageText = document.getElementById("msg-text");

                    if (messageBox && messageText) {

                        messageText.innerText = data.message;


                        messageBox.classList.remove('d-none');


                        setTimeout(() => {
                            messageBox.classList.add('d-none');
                        }, 3000);
                    }
                }
            })
            .catch(error => {
                console.error('Greška:', error);
            });
    })


    document.addEventListener('click', function(e) {
        const btnPlus = e.target.closest('.btn-plus');
        const btnMinus = e.target.closest('.btn-minus');

        if (!btnPlus && !btnMinus) return;

        e.preventDefault();
        const container = e.target.closest('.quantity-container');
        const input = container.querySelector('.qty-input');
        const itemTotalDisplay = container.querySelector('.item-total');

        const itemId = container.dataset.item;
        const pricePerUnit = parseFloat(container.dataset.price);
        let currentValue = parseInt(input.value) || 1;

        let newValue = btnPlus ? currentValue + 1 : (currentValue > 1 ? currentValue - 1 : 1);
        if (newValue === currentValue) return;

        // UI Update
        input.value = newValue;
        itemTotalDisplay.innerText = (pricePerUnit * newValue).toLocaleString('sr-RS') + ' RSD';
        calculateCartTotal();

        // Database Update
        fetch(`/cart/update`, {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "Accept": "application/json",
                "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content,
            },
            body: JSON.stringify({ item_id: itemId, quantity: newValue })
        })
            .then(res => res.json())
            .catch(err => console.error("Greška pri upisu:", err));
    });
});
