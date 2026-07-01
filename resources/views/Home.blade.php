<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    {{-- <link rel="stylesheet" href="{{ asset('/css/signin.css') }}"> --}}
    <link rel="stylesheet" href="{{ asset('/css/login.css') }}">
    <title>Document</title>
</head>

<body>
    <div class="container">
        @auth
            <h1 style="color: white">Welcome user: ******</h1>
            <form action="/logout" method="POST">
                @csrf
                <button type="submit">Logout</button>
            </form>
        @else
            <div class="log-in-register">
                <div class="form_box">
                    <h1>Sign up</h1>
                    <form class="login" name="form" action="/register" method="POST">
                        @csrf
                        <div class="section" id="secone">
                            <div id="float">user name</div>
                            <img src="{{ asset('IMGs/IGCK7568.PNG') }}" alt="">
                            <input type="text" name="name" id="username" placeholder="Enter username">
                        </div>
                        <div class="section" id="sectwo">
                            <div id="float2">enter email</div>
                            <img src="{{ asset('IMGs/GHPG0498.PNG') }}" alt="">
                            <input type="email" name="email" id="email" placeholder="Enter email-address">
                        </div>
                        <div class="section" id="secthree">
                            <div id="float3">create password</div>
                            <img src="{{ asset('IMGs/BJII2106.PNG') }}" alt="" id="unsee">
                            <input type="password" name="password" id="password" placeholder="create password">
                        </div>
                        <button type="submit">Create Account</button>
                    </form>
                    <p>Already a member ? <a href="loginpage.html">log in</a></p>
                </div>
                <div class="form_box">
                    <h1>Log In</h1>
                    <form class="login" name="form" autocomplete="off" action="/login" method="POST">
                        @csrf
                        <div class="section" id="sectionone">
                            <div id="login-float">user name</div>
                            <img src="{{ asset('IMGs/IGCK7568.PNG') }}" alt="">
                            <input autocomplete="off" type="text" name="loginName" id="login-username"
                                placeholder="Enter username">
                        </div>
                        <div class="section" id="sectiontwo">
                            <div id="login-float2">create password</div>
                            <img src="{{ asset('IMGs/BJII2106.PNG') }}" alt="" id="login-unsee">
                            <input autocomplete="off" type="password" name="loginPassword" id="login-password"
                                placeholder="Enter password">
                        </div>
                        <button type="submit">Login</button>
                    </form>
                    <p>Not Regestered? <a href="Sign-in page.html">Create an account</a></p>
                </div>
            </div>
        @endauth
    </div>

    {{-- <script>
        let password = document.getElementById("password");
        let username = document.getElementById("username");
        let submit = document.getElementById("submit");
        let email = document.getElementById("email");
        let secone = document.getElementById("secone");
        let sectwo = document.getElementById("sectwo");
        let secthree = document.getElementById("secthree");
        let float = document.getElementById("float");
        let float2 = document.getElementById("float2");
        let float3 = document.getElementById("float3");
        let unsee = document.getElementById("unsee");
        let confirmunsee = document.getElementById("confirmunsee");
        unsee.onclick = function () {
            if (password.type == "password") {
                password.type = "text";
                unsee.src = "QAQK8513.PNG";
            } else {
                password.type = "password";
                unsee.src = "BJII2106.PNG";
            }
        }
        function validated() {
            if (username.value.length < 2) {
                secone.style.border = "1.5px solid turquoise";
                float.style.display = "flex";
                username.focus();
                return false;
            } else {
                secone.style.border = "none";
                float.style.display = "none";
            }
            if (email.value.length < 20) {
                sectwo.style.border = "1.5px solid turquoise";
                float2.style.display = "flex";
                email.focus();
                return false;
            } else {
                sectwo.style.border = "none";
                float2.style.display = "none";
            }
            if (password.value.length < 6) {
                secthree.style.border = "1.5px solid turquoise";
                float3.style.display = "flex";
                password.focus();
                return false;
            } else {
                secthree.style.border = "none";
                float3.style.display = "none";
                return true;
            }
        }
        
    </script>
    <script src="{{asset('js/signin.js')}}"></script> --}}
</body>

</html>
