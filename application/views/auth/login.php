<!DOCTYPE html>
<html lang="en">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login | CI3 Multi Login</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* Konfigurasi Tailwind Kustom */
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'primary-soft': '#3b82f6', /* Blue 500 */
                        'secondary-calm': '#60a5fa', /* Blue 400 */
                        // Card background akan dihandle oleh CSS kustom
                        'card-bg-transparent': 'rgba(255, 255, 255, 0.7)', 
                    },
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    }
                }
            }
        }

        /* Gaya Kustom untuk Body dengan Background Image */
        body {
            /* GANTI URL INI DENGAN PATH GAMBAR ANDA */
            background-image: url('<?php echo base_url("assets/images/background/login_bg.jpg"); ?>'); 
            background-size: cover;
            background-position: center;
            font-family: theme('fontFamily.sans');
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            /* Opsional: Efek blur/overlay pada background */
            position: relative;
        }

        /* Gaya Transparan (Frosted Glass) pada Form Login */
        .login-card {
            background-color: theme('colors.card-bg-transparent'); /* Semi-transparan */
            backdrop-filter: blur(8px); /* Efek Frosted Glass (diperlukan untuk modern) */
            -webkit-backdrop-filter: blur(11px); /* Dukungan Webkit */
            border: 2px solid rgba(255, 255, 255, 0.3); /* Sedikit border putih */
            transition: all 0.3s ease-in-out;
        }
        
        .login-card:hover {
            transform: translateY(-1px);
            box-shadow: 0 15px 35px rgba(2,2,2,2); /* Bayangan lebih kuat saat hover */
        }

        /* Memastikan teks kontras di atas latar belakang transparan */
        .login-card h1, .login-card label {
            color: #1f2937; /* Darker text for contrast */
        }
    </style>
</head>

<body>
    <div class="w-full max-w-sm p-6 sm:p-8">
        <div class="login-card rounded-xl shadow-2xl">
            <section class="p-8">
                
                <h1 class="text-3xl font-extrabold mb-6 text-center">
                    <span class="text-primary-soft mr-1">CI3</span> Login
                </h1>

                <?php echo form_open('auth/login'); ?>
                    
                    <?php if ($this->session->flashdata('error')): ?>
                        <div class="p-3 mb-4 text-sm text-red-700 bg-red-100/80 rounded-lg" role="alert">
                            <?php echo $this->session->flashdata('error'); ?>
                        </div>
                    <?php endif; ?>

                    <?php echo validation_errors('<div class="p-3 mb-4 text-sm text-yellow-700 bg-yellow-100/80 rounded-lg">', '</div>'); ?>

                    <div class="mb-4">
                        <label for="username" class="block text-sm font-bold mb-1">Username</label>
                        <input type="text" id="username" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-secondary-calm focus:border-secondary-calm focus:outline-none transition duration-150 bg-white/70" name="username" placeholder="Masukkan Username Anda" required value="<?php echo set_value('username'); ?>" />
                    </div>
                    
                    <div class="mb-6">
                        <label for="password" class="block text-sm font-bold mb-1">Password</label>
                        <input type="password" id="password" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-secondary-calm focus:border-secondary-calm focus:outline-none transition duration-150 bg-white/70" name="password" placeholder="Masukkan Password Anda" required />
                    </div>
                    
                    <div>
                        <button type="submit" class="w-full py-2 px-4 bg-primary-soft text-white font-semibold rounded-lg shadow-md hover:bg-secondary-calm focus:outline-none focus:ring-2 focus:ring-primary-soft focus:ring-opacity-50 transition duration-300">
                            Masuk
                        </button>
                    </div>

                    <div class="mt-8 text-center text-sm text-gray-700">
                        Multi Login CI3 Project
                    </div>
                    <div class="text-center text-xs text-gray-500 mt-2">
                        &copy;<?php echo date('Y'); ?> All Rights Reserved.
                    </div>
                
                <?php echo form_close(); ?>
            </section>
        </div>
    </div>
</body>
</html>