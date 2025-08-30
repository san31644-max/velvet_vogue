document.querySelectorAll('.product-card').forEach(card => {
  card.addEventListener('click', async (e) => {
    e.preventDefault();
    const id = card.dataset.id;
    const res = await fetch(`php/get_product_details.php?id=${id}`);
    const data = await res.json();

    document.getElementById('modalImage').src = 'images/' + data.image;
    document.getElementById('modalName').textContent = data.name;
    document.getElementById('modalDescription').textContent = data.description;
    document.getElementById('modalPrice').textContent = data.price;

    document.getElementById('sizes').innerHTML = ['S', 'M', 'L', 'XL'].map(size => 
      `<button class="size-btn" data-size="${size}">${size}</button>`
    ).join('');

    document.getElementById('productModal').style.display = 'flex';
  });
});

document.querySelector('.close-btn').addEventListener('click', () => {
  document.getElementById('productModal').style.display = 'none';
});
