<x-auth-layout>
    <x-slot name="title">Register</x-slot>

    <style>
        body {
            background: #1b037bff; /* dark base */
            color: #fff;
            font-family: Arial, sans-serif;
        }

        .btn-register {
            background: linear-gradient(90deg, #3627d9ff, #02197cff);
            border: none;
            font-weight: bold;
            color: #fff;
            transition: 0.3s ease;
            border-radius: 8px;
            box-shadow: 0px 4px 12px rgba(37, 72, 243, 0.96);
            padding: 10px;
        }

        .btn-register:hover {
            background: linear-gradient(90deg, #03076cff, #0126beff);
            transform: scale(1.05);
            box-shadow: 0px 6px 16px rgba(33, 147, 234, 0.7);
        }

        .ff {
            background: linear-gradient(90deg, #2b40dbff, #1a099aff, #09046eff);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .card {
            background: linear-gradient(90deg, #0d0071ff, #1e28e3ff, #315ee6ff);
            border-radius: 12px;
            border: none;
            box-shadow: 0px 6px 20px rgba(7, 83, 176, 0.6);
        }

        .form-control {
            background: #0107b7ff; /* dark field background */
            color: #fff; /* make text readable */
            border: 1px solid #0d0337ff;
            border-radius: 10px;
            padding: 10px;
            transition: 0.3s;
        }

        .form-control::placeholder {
            color: #95acf7ff;
        }

        .form-control:focus {
            background: #3557ffff;
            border-color: #0046c7ff;
            box-shadow: 0 0 8px rgba(33, 45, 100, 0.6);
        }

        .text-accent {
            color: #04023cff; /* brighter so it's readable on dark */
            font-weight: bold;
        }

        .text-muted {
            color: #0c054bff !important;
        }

        a.text-accent:hover {
            color: #43daeeff;
        }
    </style>

    <form method="POST" action="/register" class="ff">
        @csrf
        <div class="card register-card p-4 mx-auto mt-5" style="max-width: 30rem;">
            <div class="text-center mb-4">
                <img src="{{ asset('images/blue.png') }}" alt="Eve Logo" class="img-fluid logo" style="max-height: 100px;">
                <h3 class="mt-2 text-accent">Create a New Account</h3>
            </div>

            <input type="text" class="form-control mb-3" placeholder="Full Name" name="name" required />
            <input type="email" class="form-control mb-3" placeholder="Email" name="email" required />
            <input type="password" class="form-control mb-3" placeholder="Password" name="password" minlength="6" required />
            <input type="password" class="form-control mb-3" placeholder="Confirm Password" name="password_confirmation" minlength="6" required />

            <button type="submit" class="btn btn-register w-100">Register</button>

            <div class="text-center mt-3">
                <p class="text-muted">Already have an account? <a href="/login" class="text-accent">Login here</a></p>
            </div>
        </div>
    </form>
</x-auth-layout>


