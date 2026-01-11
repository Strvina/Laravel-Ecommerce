console.log('cart-toast loaded');

document.addEventListener('DOMContentLoaded', () => {

    document.addEventListener('click', function(e) {
        const btn = e.target.closest('.add-to-cart');
        if (!btn) return;

        e.preventDefault();
        if (btn.disabled) return;

        btn.disabled = true;

        const url = btn.dataset.url;

        fetch(url, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) showToast(data.dog);
        })
        .catch(console.error)
        .finally(() => {
            btn.disabled = false;
        });
    });

   function showToast(dog) {
    let container = document.getElementById('cartToastContainer');

    if (!container) {
        container = document.createElement('div');
        container.id = 'cartToastContainer';
        container.style.position = 'fixed';
        container.style.bottom = '20px';
        container.style.right = '20px';
        container.style.zIndex = '99999';
        container.style.display = 'flex';
        container.style.flexDirection = 'column';
        container.style.gap = '10px';
        document.body.appendChild(container);
    }

    const toast = document.createElement('div');
    toast.style.background = '#16a34a'; // green
    toast.style.color = '#fff';
    toast.style.padding = '12px 16px';
    toast.style.borderRadius = '10px';
    toast.style.display = 'flex';
    toast.style.alignItems = 'center';
    toast.style.gap = '10px';
    toast.style.boxShadow = '0 10px 25px rgba(0,0,0,0.3)';
    toast.style.minWidth = '260px';

    toast.innerHTML = `
        <img src="/images/${dog.image}" style="width:48px;height:48px;border-radius:6px;object-fit:cover;">
        <div style="font-size:14px">
            <strong>${dog.name}</strong> added to cart<br>
            <a href="/cart" style="color:#d1fae5;text-decoration:underline;font-size:12px">
                View cart
            </a>
        </div>
    `;

    container.appendChild(toast);

    setTimeout(() => {
        toast.remove();
    }, 4000);
}

});
