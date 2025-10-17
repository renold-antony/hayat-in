<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HayatIn</title>

    <!-- ✅ Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f4f5f7;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .navbar {
            background: #fff;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
        }

        .sidebar,
        .feed,
        .rightbar {
            background: #fff;
            border-radius: 12px;
            padding: 20px;
        }

        .sidebar {
            position: sticky;
            top: 80px;
            height: fit-content;
        }

        .rightbar {
            position: sticky;
            top: 80px;
            height: fit-content;
        }

        .post img {
            width: 100%;
            border-radius: 12px;
        }

        .post {
            border-bottom: 1px solid #eee;
            padding-bottom: 20px;
            margin-bottom: 20px;
        }

        .post .actions span {
            cursor: pointer;
        }

        .trending-item,
        .connection-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 8px 0;
            border-bottom: 1px solid #f0f0f0;
        }

        .connection-item img {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            margin-right: 10px;
        }

        .nav-link {
            color: #333;
            font-weight: 500;
        }

        .nav-link:hover {
            color: #007bff;
        }

        .nav-icon {
            height: 25px;
            width: 25px;
            object-fit: cover;
        }

        .sidebar {
            background-color: #f8f9fa;
            /* light gray background (optional) */
            height: 100vh;
            /* full viewport height */
            padding: 15px;
            display: flex;
            flex-direction: column;
            justify-content: flex-start;
            border-right: 1px solid #ddd;
            /* optional: to visually separate */
        }

        .sidebar .nav-item {
            margin-left: 10px;
            margin-top: 10px;
        }

        .sidebar .nav-link {
            color: #333;
            text-decoration: none;
        }

        .sidebar .nav-link:hover {
            color: #0d6efd;
            /* Bootstrap primary color */
        }

        .sidebar {
            background-color: #f8f9fa;
            height: 100vh;
            /* full height */
            padding: 15px;
            display: flex;
            flex-direction: column;
            border-right: 1px solid #ddd;
        }

        .sidebar a {
            font-size: 0.85rem;
        }

        .sidebar select.form-select {
            font-size: 0.85rem;
            background-color: #f8f9fa;
            border: 1px solid #ced4da;
        }

        .sidebar-footer {
            border-top: 1px solid #e0e0e0;
            padding-top: 15px;
            font-size: 0.85rem;
        }

        .sidebar-footer .footer-links a {
            transition: color 0.2s ease;
        }

        .sidebar-footer .footer-links a:hover {
            color: #0d6efd;
            /* Bootstrap primary color */
        }

        .sidebar-footer .language-select select {
            cursor: pointer;
            font-size: 0.85rem;
        }

        .navbar-brand.active img {
            border-bottom: 2px solid #000;
            /* underline effect */
            padding-bottom: 3px;
        }

        .navbar-brand img {
            transition: border-color 0.3s;
        }
    </style>
</head>

<body>

    <nav class="navbar navbar-light navbar-expand-lg sticky-top p-3 bg-white">
        <div class="container-fluid">
            <a href="#" class="navbar-brand fw-bold text-primary fs-3" style="margin-left: 25px;">Hayat In</a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarContent">
                <div class="d-flex ms-3">
                    <a href="#" class="navbar-brand p-0">
                        <img src="{{ asset('img/home.png') }}" alt="Home" class="img-fluid" style="height: 25px; margin-left: 90px;">
                    </a>

                    <a href="#" class="navbar-brand p-0 me-2">
                        <img src="{{ asset('img/view.svg') }}" alt="View" class="img-fluid" style="height: 25px; margin-left: 60px;">
                    </a>

                    <a href="#" class="navbar-brand p-0 me-2">
                        <img src="{{ asset('img/tiles.webp') }}" alt="Business" class="img-fluid" style="height: 35px; margin-left: 80px;">
                    </a>

                    <a href="#" class="navbar-brand p-0 me-2">
                        <img src="{{ asset('img/biss.svg') }}" alt="Business" class="img-fluid" style="height: 25px; margin-left: 80px;">
                    </a>
                </div>

                <!-- <div style="display: flex; justify-content: flex-end; align-items: center; gap: 10px; max-width: 600px; margin-left:10px;; border: 1px solid #f0eaeaff; border-radius: 10px; padding: 6px;">
                </div> -->
                <div style="display: flex; justify-content: flex-end; align-items: center; gap: 10px; max-width: 600px; margin: auto; border: 1px solid #e7ddddff; border-radius: 10px; padding: 6px;">


                    <input  type="search" placeholder="Register Your Business" readonly aria-label="Search" style="text-align: center;">
                    <form class="d-flex ms-auto align-items-center gap-3" style="max-width: 400px;">

                        <a href="#" class="nav-link p-0">
                            <img src="{{ asset('img/add.jpg') }}" alt="Add" class="nav-icon">
                        </a>

                        <a href="#" class="nav-link p-0">
                            <img src="{{ asset('img/mass.jpg') }}" alt="Messages" class="nav-icon">
                        </a>

                        <a href="#" class="nav-link p-0">
                            <img src="{{ asset('img/bell.png') }}" alt="Notifications" class="nav-icon">
                        </a>

                        <div class="d-flex align-items-center">
                            <img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png" width="35" class="rounded-circle me-2" alt="User">
                        </div>
                    </form>
                </div>


            </div>
        </div>
    </nav>

    <div class="container-fluid mt-4">
        <div class="row g-4">

            <div class="col-12 col-md-2 sidebar d-flex flex-column">
                <div class="position-relative mb-3">
                    <input class="form-control ps-5" type="search" placeholder="Search" aria-label="Search">
                    <img src="{{ asset('img/search.png') }}"
                        alt="Search Icon"
                        class="position-absolute top-50 start-0 translate-middle-y ms-3"
                        style="width: 20px; height: 20px;">
                </div>

                <ul class="nav flex-column small mt-3">
                    <li class="nav-item d-flex align-items-center mb-2">
                        <img src="{{ asset('img/vid.webp') }}" alt="Videos" class="me-2" style="width:18px; height:18px;">
                        <a class="nav-link p-0" href="#">Videos for You</a>
                    </li>

                    <li class="nav-item d-flex align-items-center mb-2">
                        <img src="{{ asset('img/not.png') }}" alt="Blogs" class="me-2" style="width:18px; height:18px;">
                        <a class="nav-link p-0" href="#">Blogs</a>
                    </li>

                    <li class="nav-item d-flex align-items-center mb-2">
                        <img src="{{ asset('img/101.jpeg') }}" alt="Saved" class="me-2" style="width:18px; height:18px;">
                        <a class="nav-link p-0" href="#">Saved</a>
                    </li>

                    <li class="nav-item d-flex align-items-center mb-2">
                        <img src="{{ asset('img/dp.png') }}" alt="Profile" class="me-2" style="width:18px; height:18px;">
                        <a class="nav-link p-0" href="#">Profile</a>
                    </li>

                    <li class="nav-item d-flex align-items-center mb-2">
                        <img src="{{ asset('img/ask.png') }}" alt="Enquiry" class="me-2" style="width:18px; height:18px;">
                        <a class="nav-link p-0" href="#">Enquiry</a>
                    </li>

                    <li class="nav-item d-flex align-items-center">
                        <img src="{{ asset('img/good.png') }}" alt="Recommendation" class="me-2" style="width:18px; height:18px;">
                        <a class="nav-link p-0" href="#">Recommendation</a>
                    </li>
                </ul>

                <div class="mt-auto pt-4 sidebar-footer">
                    <div class="footer-links">
                        <div class="d-flex gap-3 flex-wrap mb-2">
                            <a href="#" class="text-muted text-decoration-none">About Us</a>
                            <a href="#" class="text-muted text-decoration-none">Business Pro</a>
                        </div>

                        <div class="d-flex gap-3 flex-wrap mb-2">
                            <a href="#" class="text-muted text-decoration-none">Help Center</a>
                            <a href="#" class="text-muted text-decoration-none">FAQ</a>
                        </div>

                        <div class="d-flex gap-3 flex-wrap mb-2">
                            <a href="#" class="text-muted text-decoration-none">Career</a>
                            <a href="#" class="text-muted text-decoration-none">Privacy & Terms</a>
                        </div>
                        <div class="d-flex gap-3 flex-wrap mb-2">
                            <a href="#" class="text-muted text-decoration-none">Language</a>
                        </div>
                    </div>

                    <!-- <div class="language-select mt-3">
                        <select class="form-select form-select-sm border-0 bg-light rounded-pill shadow-sm">
                            <option selected disabled>Language</option>
                            <option value="ta">Tamil</option>
                            <option value="en">English</option>
                            <option value="ml">Malayalam</option>
                        </select>
                    </div> -->
                </div>


            </div>



            <div class="col-11 col-md-6 feed" style="width:500px;margin-left: 80px;margin-right: 80px;">
                @yield('content')
            </div>

            <div class="col-12 col-md-3 rightbar" style="margin-left: 2px;">
                <h6 class="fw-bold mb-3">Trending ></h6>



                <div style="display: flex; justify-content: space-between; align-items: center;margin-top: 20px;">
                    <div style="display: flex; align-items: center; gap: 8px;">
                        <img src="{{ asset('follimg/des.webp') }}" alt="Customer Image"
                            style="width: 40px; height: 40px; object-fit: contain;">
                        <span style="font-size: 14px; line-height: 1.4;">
                            <b style="font-size: 14px;">Dubai Desert Safari</b> <br>
                            <b style="font-size: 12px;">1.8 km | Al Wahda Mall</b>
                        </span>

                    </div>
                    <span class="badge  text-dark">
                        <a href="#" class="btn btn-primary"
                            style="text-decoration: none; color: white; font-size: 10px; padding: 1px 10px; border-radius: 4px;">Follow
                        </a><br>
                        5.0 ★</span>

                </div>
                <div style="display: flex; justify-content: space-between; align-items: center;margin-top: 20px;">
                    <div style="display: flex; align-items: center; gap: 8px;">
                        <img src="{{ asset('follimg/nujj.jpg') }}" alt="Customer Image"
                            style="width: 40px; height: 40px; object-fit: contain;">
                        <span style="font-size: 14px; line-height: 1.4;">
                            <b style="font-size: 14px;">Nujum Desert Camp</b> <br>
                            <b style="font-size: 12px;">1.8 km | Al Wahda Mall</b>
                        </span>

                    </div>
                    <span class="badge  text-dark">
                        <a href="#" class="btn btn-primary"
                            style="text-decoration: none; color: white; font-size: 10px; padding: 1px 10px; border-radius: 4px;">Follow
                        </a><br> 5.0 ★</span>

                </div>
                <div style="display: flex; justify-content: space-between; align-items: center;margin-top: 20px;">
                    <div style="display: flex; align-items: center; gap: 8px;">
                        <img src="{{ asset('follimg/des.webp') }}" alt="Customer Image"
                            style="width: 40px; height: 40px; object-fit: contain;">
                        <span style="font-size: 14px; line-height: 1.4;">
                            <b style="font-size: 14px;">Dubai Desert Safari</b> <br>
                            <b style="font-size: 12px;">1.8 km | Al Wahda Mall</b>
                        </span>

                    </div>
                    <span class="badge  text-dark">
                        <a href="#" class="btn btn-primary"
                            style="text-decoration: none; color: white; font-size: 10px; padding: 1px 10px; border-radius: 4px;">Follow
                        </a><br> 5.0 ★</span>

                </div>
                <div style="display: flex; justify-content: space-between; align-items: center;margin-top: 20px;">
                    <div style="display: flex; align-items: center; gap: 8px;">
                        <img src="{{ asset('follimg/nujj.jpg') }}" alt="Customer Image"
                            style="width: 40px; height: 40px; object-fit: contain;">
                        <span style="font-size: 14px; line-height: 1.4;">
                            <b style="font-size: 14px;">Dubai Desert Safari</b> <br>
                            <b style="font-size: 12px;">1.8 km | Al Wahda Mall</b>
                        </span>

                    </div>
                    <span class="badge  text-dark">
                        <a href="#" class="btn btn-primary"
                            style="text-decoration: none; color: white; font-size: 10px; padding: 1px 10px; border-radius: 4px;">Follow
                        </a><br> 5.0 ★</span>

                </div>
                <div style="display: flex; justify-content: space-between; align-items: center;margin-top: 20px;">
                    <div style="display: flex; align-items: center; gap: 8px;">
                        <img src="{{ asset('follimg/des.webp') }}" alt="Customer Image"
                            style="width: 40px; height: 40px; object-fit: contain;">
                        <span style="font-size: 14px; line-height: 1.4;">
                            <b style="font-size: 14px;">Dubai Desert Safari</b> <br>
                            <b style="font-size: 12px;">1.8 km | Al Wahda Mall</b>
                        </span>

                    </div>
                    <span class="badge  text-dark">
                        <a href="#" class="btn btn-primary"
                            style="text-decoration: none; color: white; font-size: 10px; padding: 1px 10px; border-radius: 4px;">Follow
                        </a><br> 5.0 ★</span>

                </div>
                <div style="display: flex; justify-content: space-between; align-items: center;margin-top: 20px;">
                    <div style="display: flex; align-items: center; gap: 8px;">
                        <img src="{{ asset('follimg/des.webp') }}" alt="Customer Image"
                            style="width: 40px; height: 40px; object-fit: contain;">
                        <span style="font-size: 14px; line-height: 1.4;">
                            <b style="font-size: 14px;">Dubai Desert Safari</b> <br>
                            <b style="font-size: 12px;">1.8 km | Al Wahda Mall</b>
                        </span>

                    </div>
                    <span class="badge  text-dark">
                        <a href="#" class="btn btn-primary"
                            style="text-decoration: none; color: white; font-size: 10px; padding: 1px 10px; border-radius: 4px;">Follow
                        </a><br> 5.0 ★</span>

                </div>




                <hr class="my-3">
                <h6 class="fw-bold mb-3">Connections ></h6>

                <div class="connection-item">
                    <div class="d-flex align-items-center">
                        <img src="https://randomuser.me/api/portraits/men/1.jpg" alt="User">
                        <span>Najm Al-Barq</span>
                    </div>
                    <button class="btn btn-sm btn-outline-primary">Connect</button>
                </div>

                <div class="connection-item">
                    <div class="d-flex align-items-center">
                        <img src="https://randomuser.me/api/portraits/women/2.jpg" alt="User">
                        <span>Lina</span>
                    </div>
                    <button class="btn btn-sm btn-outline-primary">Connect</button>
                </div>

                <div class="connection-item">
                    <div class="d-flex align-items-center">
                        <img src="https://randomuser.me/api/portraits/men/3.jpg" alt="User">
                        <span>Amal Zakariya</span>
                    </div>
                    <button class="btn btn-sm btn-outline-primary">Connect</button>
                </div>
                <div class="connection-item">
                    <div class="d-flex align-items-center">
                        <img src="https://randomuser.me/api/portraits/men/1.jpg" alt="User">
                        <span>Najm Al-Barq</span>
                    </div>
                    <button class="btn btn-sm btn-outline-primary">Connect</button>
                </div>
                <div class="connection-item">
                    <div class="d-flex align-items-center">
                        <img src="https://randomuser.me/api/portraits/women/2.jpg" alt="User">
                        <span>Lina</span>
                    </div>
                    <button class="btn btn-sm btn-outline-primary">Connect</button>
                </div>

                <div class="connection-item">
                    <div class="d-flex align-items-center">
                        <img src="https://randomuser.me/api/portraits/men/3.jpg" alt="User">
                        <span>Amal Zakariya</span>
                    </div>
                    <button class="btn btn-sm btn-outline-primary">Connect</button>
                </div>
            </div>


        </div>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const navItems = document.querySelectorAll('.navbar-brand');

            navItems.forEach(item => {
                item.addEventListener('click', (e) => {
                    e.preventDefault();

                    // Remove active class from all
                    navItems.forEach(i => i.classList.remove('active'));

                    // Add active class to clicked one
                    item.classList.add('active');
                });
            });
        });
    </script>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>