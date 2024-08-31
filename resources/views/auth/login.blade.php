<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title> Light Academy </title>
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/logo-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="96x96" href="{{ asset('images/logo-96x96.png') }}">
    <link rel="icon" type="image/png" sizes="192x192" href="{{ asset('images/logo-192x192.png') }}">
    
        
    <link rel="stylesheet" href="css/auth.css">
    </head>

<style>
    body {




    /* background: linear-gradient(90deg, black, gold); */
    }
    #loginconnexion{
        width: 40%;
        padding: 10px;
        margin-left: 29%;
        background: linear-gradient(78deg,  rgb(119, 0, 255), rgb(220, 215, 215));
    }


</style>
<body >
    <form method="POST" action="{{ route('login') }}" class="bg-white">


        @csrf
        @method('POST')

        <div class="home-box">




            <div class="left bg-dark">

                <img src="{{ asset('images/logo.png') }}" alt="">
            </div>
            <div class="right">

                <img src="https://cdn-icons-png.flaticon.com/512/6681/6681204.png" alt="" class="imglogin">


                @if (Session::get('success'))
                    <div class="success_span">{{ Session::get('success') }}</div>
                @endif
                <div class="form-input">
                    <span><i class="fa fa-envelope-o"></i></span>
                    <input type="email" name="email" placeholder="Email Address" tabindex="10" required>
                  </div>
                  @error('email')
                  <div class="message">{{ $message }}</div>
                  @enderror
                  <div class="form-input">
                    <span><i class="fa fa-key"></i></span>
                    <input type="password" name="password" placeholder="Password" id="password" required>
                    <i class="bi bi-eye-slash" id="togglePassword"></i>

                  </div>





               
              <button type="submit" id="loginconnexion" > Connexion</button>


            </div>
            <!-- End Btn -->
            <!-- End Btn2 -->
        </div>
        <!-- End Box -->
    </form>


</body>

</html>
<script>
    const togglePassword = document.querySelector("#togglePassword");
    const password = document.querySelector("#password");

    togglePassword.addEventListener("click", function () {
        const type = password.getAttribute("type") === "password" ? "text" : "password";
        password.setAttribute("type", type);

        // toggle the icon
        this.classList.toggle("bi-eye");
    });


</script>
