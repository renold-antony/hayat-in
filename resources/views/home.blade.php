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

    .navbar-brand.active b {
        border-bottom: 2px solid #000;
        padding-bottom: 3px;
    }

    .navbar-brand b {
        transition: border-color 0.3s;
    }
</style>
<div class="scroll-container">
    <div class="scroll-item">
        <a href="https://www.agoda.com/fairmont-bab-al-bahr/hotel/abu-dhabi-ae.html?cid=1844104&ds=D%2FlYKMddiuFFaEG3" target="_blank">
            <img src="{{ asset('abhudubai/al-bahar.jpeg') }}" alt="Hotel" style="width: 200px;">
        </a>
        <p style="display: flex; align-items: center;">
            <img src="{{ asset('icons/icon1.png') }}" style="width: 30px; margin-right: 8px;">
            Fairmont Bab Al Bahr
        </p>

    </div>
    <div class="scroll-item">
        <a href="https://www.fairmont.com/en/hotels/abu-dhabi/fairmont-bab-al-bahr.html" target="_blank">
            <img src="{{ asset('abhudubai/bab.jpg') }}" alt="Beach Club" style="width: 200px;" />
        </a>

        <p style="display: flex; align-items: center;">
            <img src="{{ asset('icons/icon2.jpg') }}" style="width: 30px; margin-right: 8px;">
            Luxury Hotel in Abu Dhabi
        </p>
    </div>

    <div class="scroll-item">
        <a href="https://www.timeoutabudhabi.com/offer/444044-abu-dhabis-fairmont-bab-al-bahr-launches-two-new-deals" target="_blank">

            <img src="{{ asset('abhudubai/food.jpg') }}" alt="Novotel" style="width: 200px;" />
        </a>

        <p style="display: flex; align-items: center;">
            <img src="{{ asset('icons/icon3.png') }}" style="width: 30px; margin-right: 8px;">
            Al Bahr launches two new deals
        </p>
    </div>
    <div class="scroll-item">
        <a href="https://fairmontmarina.abudhabitophotels.com/en/" target="_blank">

            <img src="{{ asset('abhudubai/marina.jpg') }}" alt="Restaurant" style="width: 200px;" />
        </a>

        <p style="display: flex; align-items: center;">
            <img src="{{ asset('icons/icon1.png') }}" style="width: 30px; margin-right: 8px;">
            abudhabitophotels
        </p>
    </div>
    <div class="scroll-item">
        <a href="https://www.saveto.com/ae/project/fairmont-abu-dhabi-resort" target="_blank">

            <img src="{{ asset('abhudubai/resort.png') }}" alt="Restaurant" style="width: 200px;" />
        </a>

        <p style="display: flex; align-items: center;">
            <img src="{{ asset('icons/icon5.png') }}" style="width: 30px; margin-right: 8px;">
            Fairmont Abu Dhabi Resort
        </p>
    </div>
    <div class="scroll-item">
        <a href="https://www.agoda.com/fairmont-bab-al-bahr/hotel/abu-dhabi-ae.html?cid=1844104&ds=D%2FlYKMddiuFFaEG3" target="_blank">

            <img src="{{ asset('abhudubai/towersrotana.jpg') }}" alt="Restaurant" style="width: 200px;" />
        </a>

        <p style="display: flex; align-items: center;">
            <img src="{{ asset('icons/icon1.png') }}" style="width: 30px; margin-right: 8px;">
            Fairmont Bab Al Bahr
        </p>
    </div>
</div>
<div class="d-flex ms-3" style=" margin-top: 20px;">
    <a href="#" class="navbar-brand p-0 text-center" style="height: 25px; margin-left: 50px;"> <b>Discover</b></a>
    <a href="#" class="navbar-brand p-0 text-center" style="height: 25px; margin-left: 50px;"><b>Following</b></a>
    <a href="#" class="navbar-brand p-0 text-center" style="height: 25px; margin-left: 50px;"> <b>Connections</b></a>

</div>

<div class="post" style=" margin-top: 40px;">

    <div>
        <div style="display: flex; justify-content: space-between; align-items: center;">
            <div style="display: flex; align-items: center; gap: 8px;">
                <img src="{{ asset('follimg/icon3.png') }}" alt="Customer Image"
                    style="width: 40px; height: 40px; object-fit: contain;">
                <span>
                    <b>Al Bahr launches two new deals</b> <br>
                    Al Bahr launches
                </span>
            </div>
            <a href="" style="text-decoration: none; color: blue;">Follow</a>
        </div><br>


        <div style="width: 100%; height: 300px; position: relative; overflow: hidden; border-radius: 8px;">

            <img src="{{ asset('follimg/food.jpg') }}" alt="Customer Image">
        </div>

        <div class="d-flex justify-content-between  text-muted actions" style=" margin-top: 20px;">
            <span><img src="{{ asset('follimg/heart.jpg') }}" alt="Restaurant" style="width: 30px;" />254</span>|
            <span><img src="{{ asset('follimg/mass.jpg') }}" alt="Restaurant" style="width: 30px;" />1k</span>|
            <span><img src="{{ asset('follimg/share.png') }}" alt="Restaurant" style="width: 30px;" />800</span>

        </div>
        <p class="mt-2 mb-1">Enjoy daily Happy Hour at Café 28 with great prices on your favorite drinks. Available from 12 PM to</p>
        <small class="text-muted">#EnjoyDaily #HappyHour</small>


    </div>
    <div>
        <div style="display: flex; justify-content: space-between; align-items: center;margin-top: 10px;">
            <div style="display: flex; align-items: center; gap: 8px;">
                <img src="{{ asset('follimg/img2.jpeg') }}" alt="Customer Image"
                    style="width: 40px; height: 40px; object-fit: contain;">
                <span>
                    <b>Fairmount Babal Bahar</b> <br>
                    Fairmount
                </span>
            </div>
            <a href="" style="text-decoration: none; color: blue;">Follow</a>
        </div><br>


        <div style="width: 100%; height: 300px; position: relative; overflow: hidden; border-radius: 8px;">
            <video
                src="{{ asset('follimg/vid1.mp4') }}"
                controls
                autoplay
                muted
                loop
                style="width: 100%; height: 100%; object-fit: cover; border-radius: 8px;">
            </video>
        </div>


        <div class="d-flex justify-content-between  text-muted actions" style=" margin-top: 20px;">
            <span><img src="{{ asset('follimg/heart.jpg') }}" alt="Restaurant" style="width: 30px;" />254</span>|
            <span><img src="{{ asset('follimg/mass.jpg') }}" alt="Restaurant" style="width: 30px;" />1k</span>|
            <span><img src="{{ asset('follimg/share.png') }}" alt="Restaurant" style="width: 30px;" />800</span>

        </div>
        <p class="mt-2 mb-1">Enjoy daily Happy Hour at Café 28 with great prices on your favorite drinks. Available from 12 PM to</p>
        <small class="text-muted">#EnjoyDaily #HappyHour</small>


    </div>
    <div>
        <div style="display: flex; justify-content: space-between; align-items: center;">
            <div style="display: flex; align-items: center; gap: 8px;">
                <img src="{{ asset('follimg/icon5.png') }}" alt="Customer Image"
                    style="width: 40px; height: 40px; object-fit: contain;">
                <span>
                    <b>Fairmont Abu Dhabi Resort</b> <br>
                    Abu Dhabi Resort
                </span>
            </div>
            <a href="" style="text-decoration: none; color: blue;">Follow</a>
        </div><br>


        <div style="width: 100%; height: 300px; position: relative; overflow: hidden; border-radius: 8px;">

            <img src="{{ asset('follimg/resort.png') }}" alt="Customer Image">
        </div>

        <div class="d-flex justify-content-between  text-muted actions" style=" margin-top: 20px;">
            <span><img src="{{ asset('follimg/heart.jpg') }}" alt="Restaurant" style="width: 30px;" />254</span>|
            <span><img src="{{ asset('follimg/mass.jpg') }}" alt="Restaurant" style="width: 30px;" />1k</span>|
            <span><img src="{{ asset('follimg/share.png') }}" alt="Restaurant" style="width: 30px;" />800</span>

        </div>
        <p class="mt-2 mb-1">Enjoy daily Happy Hour at Café 28 with great prices on your favorite drinks. Available from 12 PM to</p>
        <small class="text-muted">#EnjoyDaily #HappyHour</small>


    </div>
    <div>
        <div style="display: flex; justify-content: space-between; align-items: center;">
            <div style="display: flex; align-items: center; gap: 8px;">
                <img src="{{ asset('follimg/img1.jpeg') }}" alt="Customer Image"
                    style="width: 40px; height: 40px; object-fit: contain;">
                <span>
                    <b>Emirate Palace Mandarin Oriental</b> <br>
                    Emirate Palace
                </span>
            </div>
            <a href="" style="text-decoration: none; color: blue;">Follow</a>
        </div><br>


        <div style="width: 100%; height: 300px; position: relative; overflow: hidden; border-radius: 8px;">
            <video
                src="{{ asset('follimg/vid2.mp4') }}"
                controls
                autoplay
                muted
                loop
                style="width: 100%; height: 100%; object-fit: cover; border-radius: 8px;">
            </video>
        </div>

        <div class="d-flex justify-content-between  text-muted actions" style=" margin-top: 20px;">
            <span><img src="{{ asset('follimg/heart.jpg') }}" alt="Restaurant" style="width: 30px;" />254</span>|
            <span><img src="{{ asset('follimg/mass.jpg') }}" alt="Restaurant" style="width: 30px;" />1k</span>|
            <span><img src="{{ asset('follimg/share.png') }}" alt="Restaurant" style="width: 30px;" />800</span>

        </div>
        <p class="mt-2 mb-1">Enjoy daily Happy Hour at Café 28 with great prices on your favorite drinks. Available from 12 PM to</p>
        <small class="text-muted">#EnjoyDaily #HappyHour</small>


    </div>

</div>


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
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const navItems = document.querySelectorAll('.navbar-brand');

        navItems.forEach(item => {
            item.addEventListener('click', (e) => {
                e.preventDefault();

                // Remove active from all links
                navItems.forEach(i => i.classList.remove('active'));

                // Add active to the clicked one
                item.classList.add('active');
            });
        });
    });
</script>

@endsection