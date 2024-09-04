<!DOCTYPE html>
<html lang="en">

<head>

    <title> Light Academy </title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=Edge">
    <meta name="description"
        content="Light Academy offers comprehensive language courses and academic support for students of all levels. From beginners to advanced learners, we provide expert instruction in English, French, German, Spanish, and more.">
    <meta name="keywords"
        content="language school, English courses, French courses, German courses, Spanish courses, academic support, tutoring, primary education, secondary education, university preparation, international communication">
    <meta name="author" content="Light Academy School">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">

    <!-- links -->
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/font-awesome.min.css">
    <link rel="stylesheet" href="css/owl.carousel.css">
    <link rel="stylesheet" href="css/owl.theme.default.min.css">

    <!-- MAIN CSS -->
    <link rel="stylesheet" href="css/templatemo-style.css">

</head>

<body id="top" data-spy="scroll" data-target=".navbar-collapse" data-offset="50">

    <!-- PRE LOADER -->
    <section class="preloader">
        <div class="spinner">

            <span class="spinner-rotate"></span>

        </div>
    </section>


    <!-- MENU -->
    @include('partials.welcome.menu')



    <!-- HOME -->
    @include('partials.welcome.home')



    <!-- FEATURE -->
    @include('partials.welcome.feature')



    <!-- ABOUT -->
    @include('partials.welcome.about')


    <!-- Courses -->
    @include('partials.welcome.team')



    <!-- Courses -->
    @include('partials.welcome.courses')



    <!-- TESTIMONIAL -->
    @include('partials.welcome.testimonial')

    <!-- CONTACT -->
    @include('partials.welcome.contact')


    <!-- FAQ -->
    @include('partials.welcome.faq')

    <!-- FOOTER -->
    @include('partials.welcome.footer')


    <!-- SCRIPTS -->
    <script src="{{ asset('js/jquery.js') }}"></script>
    <script src="{{ asset('js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('js/owl.carousel.min.js') }}"></script>
    <script src="{{ asset('js/smoothscroll.js') }}"></script>
    <script src="{{ asset('js/custom.js') }}"></script>

</body>

</html>
