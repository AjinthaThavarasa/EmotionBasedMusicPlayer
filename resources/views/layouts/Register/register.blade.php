<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>HeartBeat Register</title>

<link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">

<style>

body{
margin:0;
font-family:'Roboto',sans-serif;
background:#1a0000;
display:flex;
justify-content:center;
align-items:center;
height:100vh;
color:#fff;
}

.register-container{
background:rgba(0,0,0,0.85);
width:600px;
max-width:95%;
padding:40px;
border-radius:15px;
box-shadow:0 0 25px #ff0000;
}

.register-container h1{
margin-bottom:10px;
color:#ff2e74;
text-align:center;
}

.register-container p{
font-size:12px;
color:#ccc;
margin-bottom:30px;
text-align:center;
}

form{
display:grid;
grid-template-columns:1fr 1fr;
column-gap:15px;
row-gap:10px;
}

input,select{
width:100%;
padding:12px;
border:none;
border-radius:8px;
background:#333;
color:#fff;
font-size:14px;
box-sizing:border-box;
}

input::placeholder{
color:#aaa;
}

select{
background:#333;
}

.full-width{
grid-column:1/3;
}

button{
width:100%;
padding:12px;
border:none;
border-radius:8px;
background:#ff1a1a;
color:#fff;
font-size:16px;
cursor:pointer;
transition:0.3s;
grid-column:1/3;
}

button:hover{
background:#ff4d4d;
}

.options{
grid-column:1/3;
display:flex;
justify-content:center;
margin-top:10px;
font-size:14px;
}

.options a{
color:#ff6600;
text-decoration:none;
margin-left:5px;
}

.options a:hover{
text-decoration:underline;
}

.logo{
display:flex;
justify-content:center;
align-items:center;
margin-bottom:20px;
grid-column:1/3;
}

.logo div{
width:30px;
height:30px;
background:#ff3300;
border-radius:50%;
margin-right:10px;
}

.logo span{
font-size:22px;
font-weight:bold;
color:#ff3300;
}

.message{
grid-column:1/3;
text-align:center;
margin-bottom:10px;
font-size:16px;
font-weight:bold;
display:none;
}

#success-message{
animation:fadeIn .5s ease;
}

@keyframes fadeIn{
from{opacity:0;transform:translateY(-10px);}
to{opacity:1;transform:translateY(0);}
}

@media(max-width:600px){
form{
grid-template-columns:1fr;
}
}

</style>
</head>

<body>

<div class="register-container">

{{-- SUCCESS MESSAGE --}}
@if(session('success'))
<div id="success-message" style="
background:#28a745;
color:white;
padding:12px;
border-radius:8px;
margin-bottom:15px;
text-align:center;
font-weight:500;
">
{{ session('success') }}
</div>

<script>
setTimeout(function(){
window.location.href="{{ route('welcome') }}";
},2500);
</script>
@endif


{{-- ERROR MESSAGES --}}
@if ($errors->any())
<div style="
background:#ff4d4d;
color:white;
padding:12px;
border-radius:8px;
margin-bottom:15px;
">
@foreach ($errors->all() as $error)
<div>{{ $error }}</div>
@endforeach
</div>
@endif


<form id="registerForm" action="{{ route('register.submit') }}" method="POST">
@csrf

<div class="logo">
<div></div>
<span>HeartBeat</span>
</div>

<h1 class="full-width">Create Account</h1>
<p class="full-width">Register and let music sync with your emotions.</p>

<div class="message" id="message"></div>

<input type="text" name="username" placeholder="Username" required>

<input type="email" name="email" placeholder="Email" required>

<input type="text" name="address" placeholder="Address" required>

<input type="tel" name="mobile" placeholder="Mobile Number" required>

<input type="date" name="dob" required>

<select name="gender" required>
<option value="" disabled selected>Gender</option>
<option value="male">Male</option>
<option value="female">Female</option>
<option value="other">Other</option>
</select>

<input type="password" name="password" placeholder="Password" required>

<input type="password" name="password_confirmation" placeholder="Confirm Password" required>

<button type="submit">Sign Up</button>

<div class="options">
Already have an account?
<a href="{{ route('login') }}">Login</a>
</div>

</form>

</div>

<script>

const form=document.getElementById('registerForm');
const message=document.getElementById('message');

form.addEventListener('submit',function(e){

const password=form.querySelector('input[name="password"]').value;
const confirmPassword=form.querySelector('input[name="password_confirmation"]').value;

if(password!==confirmPassword){

e.preventDefault();

message.style.display='block';
message.style.color='red';
message.textContent="Passwords do not match!";

}

});

</script>

</body>
</html>