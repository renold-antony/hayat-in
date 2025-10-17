@extends('layout')

@section('content')
<style>
    .scroll-container {
        display: flex;
        overflow-x: auto;
        gap: 12px;
        padding: 10px;
        scroll-behavior: smooth;
        -webkit-overflow-scrolling: touch;
    }

    .scroll-container::-webkit-scrollbar {
        display: none;
        /* Hide scrollbar for cleaner UI */
    }

    .scroll-item {
        min-width: 180px;
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        flex-shrink: 0;
        text-align: center;
        cursor: pointer;
        transition: transform 0.2s ease;
    }

    .scroll-item:hover {
        transform: scale(1.05);
    }

    .scroll-item img {
        width: 100%;
        height: 120px;
        object-fit: cover;
        border-top-left-radius: 12px;
        border-top-right-radius: 12px;
    }

    .scroll-item p {
        padding: 8px;
        font-size: 14px;
        font-weight: 500;
        color: #333;
    }

    .scroll-item {
        position: relative;
        width: 30px;
        height: 180px;
        overflow: hidden;
    }

    .scroll-item img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .scroll-item p {
        position: absolute;
        bottom: 3px;
        left: 10px;
        color: white;
        font-size: 0.6rem;
        font-weight: bold;
        text-shadow: 1px 1px 4px rgba(0, 0, 0, 0.7);
    }
</style>
<div class="scroll-container">
    <div class="scroll-item">
        <a href="https://www.agoda.com/fairmont-bab-al-bahr/hotel/abu-dhabi-ae.html?cid=1844104&ds=D%2FlYKMddiuFFaEG3" target="_blank">
            <img src="{{ asset('abhudubai/al-bahar.jpeg') }}" alt="Hotel" style="width: 300px;">
        </a>
        <p style="display: flex; align-items: center;">
            <img src="{{ asset('icons/icon1.png') }}" style="width: 30px; margin-right: 8px;">
            Fairmont Bab Al Bahr
        </p>

    </div>
    <div class="scroll-item">
        <a href="https://www.fairmont.com/en/hotels/abu-dhabi/fairmont-bab-al-bahr.html" target="_blank">
            <img src="{{ asset('abhudubai/bab.jpg') }}" alt="Beach Club" style="width: 300px;"/>
        </a>

        <p style="display: flex; align-items: center;">
            <img src="{{ asset('icons/icon2.jpg') }}" style="width: 30px; margin-right: 8px;">
            Luxury Hotel in Abu Dhabi
        </p>
    </div>

    <div class="scroll-item">
        <a href="https://www.timeoutabudhabi.com/offer/444044-abu-dhabis-fairmont-bab-al-bahr-launches-two-new-deals" target="_blank">

            <img src="{{ asset('abhudubai/food.jpg') }}" alt="Novotel" style="width: 300px;" />
        </a>

        <p style="display: flex; align-items: center;">
            <img src="{{ asset('icons/icon3.png') }}" style="width: 30px; margin-right: 8px;">
            Al Bahr launches two new deals
        </p>
    </div>
    <div class="scroll-item">
        <a href="https://fairmontmarina.abudhabitophotels.com/en/" target="_blank">

            <img src="{{ asset('abhudubai/marina.jpg') }}" alt="Restaurant" style="width: 300px;"/>
        </a>

        <p style="display: flex; align-items: center;">
            <img src="{{ asset('icons/icon1.png') }}" style="width: 30px; margin-right: 8px;">
            abudhabitophotels
        </p>
    </div>
    <div class="scroll-item">
        <a href="https://www.saveto.com/ae/project/fairmont-abu-dhabi-resort" target="_blank">

            <img src="{{ asset('abhudubai/resort.png') }}" alt="Restaurant" style="width: 300px;"/>
        </a>

        <p style="display: flex; align-items: center;">
            <img src="{{ asset('icons/icon5.png') }}" style="width: 30px; margin-right: 8px;">
            Fairmont Abu Dhabi Resort
        </p>
    </div>
    <div class="scroll-item">
        <a href="https://www.agoda.com/fairmont-bab-al-bahr/hotel/abu-dhabi-ae.html?cid=1844104&ds=D%2FlYKMddiuFFaEG3" target="_blank">

            <img src="{{ asset('abhudubai/towersrotana.jpg') }}" alt="Restaurant" style="width: 300px;"/>
        </a>

        <p style="display: flex; align-items: center;">
            <img src="{{ asset('icons/icon1.png') }}" style="width: 30px; margin-right: 8px;">
            Fairmont Bab Al Bahr
        </p>
    </div>
</div>
</div>

<!-- <div class="post">

    <img src="https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=800&q=80" alt="Sunset">
    <p class="mt-2 mb-1">Enjoy daily Happy Hour at Café 28 with great prices on your favorite drinks. Available from 12 PM to 5 PM.</p>
    <small class="text-muted">#EnjoyDaily #HappyHour</small>
    <div class="d-flex justify-content-between mt-3 text-muted actions">
      <span>❤️ 254</span>
      <span>💬 1k</span>
      <span>🔖 200</span>
    </div>
  </div>

  <div class="post">

    <img src="https://images.unsplash.com/photo-1551782450-a2132b4ba21d?auto=format&fit=crop&w=800&q=80" alt="Tacos">
    <p class="mt-2 mb-1">Enjoy daily Happy Hour at Café 28 with great prices on your favorite drinks. Available from 12 PM to 5 PM.</p>
    <small class="text-muted">#EnjoyDaily #HappyHour</small>
    <div class="d-flex justify-content-between mt-3 text-muted actions">
      <span>❤️ 254</span>
      <span>💬 1k</span>
      <span>🔖 200</span>
    </div>
  </div> -->
<script>
    const scrollContainer = document.querySelector('.scroll-container');

    let isDown = false;
    let startX;
    let scrollLeft;

    scrollContainer.addEventListener('mousedown', (e) => {
        isDown = true;
        startX = e.pageX - scrollContainer.offsetLeft;
        scrollLeft = scrollContainer.scrollLeft;
    });

    scrollContainer.addEventListener('mouseleave', () => {
        isDown = false;
    });

    scrollContainer.addEventListener('mouseup', () => {
        isDown = false;
    });

    scrollContainer.addEventListener('mousemove', (e) => {
        if (!isDown) return;
        e.preventDefault();
        const x = e.pageX - scrollContainer.offsetLeft;
        const walk = (x - startX) * 2;
        scrollContainer.scrollLeft = scrollLeft - walk;
    })
</script>
@endsection