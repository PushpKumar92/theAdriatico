<html lang="en" >

   <meta charset="UTF-8" >
   <meta http-equiv="X-UA-Compatible" content="IE=edge" >
   <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1" >
   <title >Aadvi The Adriatico Jaypee Sports City, Yamuna Expressway</title>
   <meta name="description" content="The Adriatico is new luxuey residential project in Jaypee Sports City, Yamuna Expressway. Presents 2/3/4 BHK flats with world-class specification." >
   <meta name="keywords" content="Aadvi The Adriatico, The Adriatico Yamuna Expressway, The Adriatico Jaypee Sports City, Aadvi The Adriatico location, The Adriatico Price List" >

   <link href="images/favicon.png" rel="shortcut icon" type="image/x-icon" >
  

   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css" >


<!-- <title>@yield('meta_title', 'Nirala Trio')</title>

<meta name="description" content="@yield('meta_description', 'Default meta description of your website.')">
<meta name="keywords" content="@yield('meta_keywords', 'keyword1, keyword2, keyword3')">
<meta name="author" content="@yield('meta_author', 'Your Brand Name')">

<meta property="og:title" content="@yield('meta_og_title', 'Default OG Title')">
<meta property="og:description" content="@yield('meta_og_description', 'Default OG Description')">
<meta property="og:image" content="@yield('meta_og_image', asset('default-og.jpg'))">
<meta property="og:type" content="website">

<meta name="twitter:title" content="@yield('meta_twitter_title', 'Default Twitter Title')">
<meta name="twitter:description" content="@yield('meta_twitter_description', 'Default Twitter Description')">
<meta name="twitter:image" content="@yield('meta_twitter_image', asset('default-twitter.jpg'))">  -->



    <link rel="icon" href="/favicon.ico" type="image/x-icon" >

    <!-- Bootstrap 5 CSS -->
   <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
     <link rel="stylesheet" href="{{asset('assets/css/style.css')}}">
     <link rel="stylesheet" href="{{asset('assets/css/magnifix-popup.js.css')}}">
   

</head>

<body>



  @include('layouts.header')


 <div class="main">
        @yield('content')
    </div>



 @include('layouts.footer')
    
  

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>


   <script src="{{asset('assets/js/jquery.magnific-popup.min.js')}}" ></script>
   <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.js" ></script>
<script>
document.addEventListener("DOMContentLoaded", function () {

  const modalEl = document.getElementById('exampleModal');
  const modal = new bootstrap.Modal(modalEl, {
    backdrop: true,
    keyboard: true
  });

  // View More button click
  document.querySelectorAll('.my-btn').forEach(btn => {
    btn.addEventListener('click', function () {
      document.getElementById('bhkType').value = this.dataset.type;
      modal.show();
    });
  });

  // Auto open modal once
  if (!sessionStorage.getItem('popupShown')) {
    modal.show();
    sessionStorage.setItem('popupShown', 'true');
  }

  // ✅ FORCE CLOSE BUTTON FIX
  document.querySelector('.close-modal-btn').addEventListener('click', function () {
    modal.hide();
  });

});
</script>


   <script >
    
   
          const scrollBtn = document.getElementById("scrollTopBtn");

    window.addEventListener("scroll", () => {
        if (window.scrollY > 300) {
            scrollBtn.classList.add("show");
        } else {
            scrollBtn.classList.remove("show");
        }
    });

    scrollBtn.addEventListener("click", () => {
        window.scrollTo({ top: 0, behavior: "smooth" });
    });
    
    const observer = new IntersectionObserver((entries) => {
  entries.forEach(entry => {
    if (entry.isIntersecting) {
      entry.target.classList.add("show");
    }
  });
});
   </script>
   
</body>
</html>