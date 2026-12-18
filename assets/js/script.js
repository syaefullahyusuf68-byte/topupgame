document.addEventListener('DOMContentLoaded', () => {
  // Pencarian game di halaman utama
  const search = document.querySelector('#gameSearch');
  const cards = document.querySelectorAll('.game-card');
  const empty = document.querySelector('#emptySearch');
  if (search) {
    search.addEventListener('input', () => {
      const keyword = search.value.toLowerCase().trim();
      let visible = 0;
      cards.forEach(card => {
        const match = card.dataset.name.includes(keyword);
        card.hidden = !match;
        if (match) visible++;
      });
      if (empty) empty.hidden = visible !== 0;
    });
  }

  // Ringkasan harga otomatis pada halaman checkout
  const packageInputs = document.querySelectorAll('input[name="package_index"]');
  const summaryPackage = document.querySelector('#summaryPackage');
  const summaryPrice = document.querySelector('#summaryPrice');
  const formatRupiah = number => new Intl.NumberFormat('id-ID', {
    style: 'currency', currency: 'IDR', maximumFractionDigits: 0
  }).format(number);

  packageInputs.forEach(input => {
    input.addEventListener('change', () => {
      if (summaryPackage) summaryPackage.textContent = input.dataset.label;
      if (summaryPrice) summaryPrice.textContent = formatRupiah(Number(input.dataset.price));
    });
  });

  const orderForm = document.querySelector('#orderForm');
  if (orderForm) {
    orderForm.addEventListener('submit', event => {
      const selected = document.querySelector('input[name="package_index"]:checked');
      const payment = document.querySelector('input[name="payment"]:checked');
      if (!selected || !payment) {
        event.preventDefault();
        alert('Pilih nominal dan metode pembayaran terlebih dahulu.');
      }
    });
  }
});