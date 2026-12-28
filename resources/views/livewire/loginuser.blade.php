 <div class="container-fluid">
     <div class="row min-vh-100">

         <aside class="court-panel col-lg-6 d-flex align-items-end p-4 p-lg-5"
             style="background-image: url('https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSCk8qWgXioQhKCRYaMcbO1yRZ45uwm5xQs6zoyIu114byP1PZpGZ17Vfk&s=10');">
             <div class="content">
                 <div class="brand">GOR Olahraga</div>
                 <p class="mt-3 mb-0 fs-5">Kelola sewa lapangan, barang, dan kafe.</p>
             </div>
         </aside>

         <main class="col-lg-6 d-flex align-items-center justify-content-center p-4 py-5">
             <div class="login-box">
                 <h1 class="mb-1">Masuk ke dashboard</h1>
                 <p class="text-secondary mb-4">Gunakan akun petugas GOR Anda.</p>

                 @if (session('status'))
                     <div class="alert alert-success" role="status">{{ session('status') }}</div>
                 @endif

                 <form wire:submit="login">
                     <div class="mb-3">
                         <label for="email" class="form-label fw-medium">email</label>
                         <input type="text" id="email" wire:model="email"
                             class="form-control @error('email') is-invalid @enderror" autocomplete="email"
                             required autofocus>
                         @error('email')
                             <div class="invalid-feedback">{{ $message }}</div>
                         @enderror
                     </div>

                     <div class="mb-3">
                         <label for="password" class="form-label fw-medium">Kata sandi</label>
                         <div class="input-group has-validation" x-data="{ show: false }">
                             <input :type="show ? 'text' : 'password'" id="password" wire:model="password"
                                 class="form-control @error('password') is-invalid @enderror"
                                 autocomplete="current-password" required>
                             <button type="button" class="btn btn-toggle" id="togglePassword" aria-controls="password"
                                 :aria-pressed="show.toString()" @click="show = !show"
                                 x-text="show ? 'Sembunyikan' : 'Tampilkan'">Tampilkan</button>
                             @error('password')
                                 <div class="invalid-feedback">{{ $message }}</div>
                             @enderror
                         </div>
                     </div>

                     <div class="d-flex justify-content-between align-items-center mb-4">
                         <div class="form-check">
                             <input type="checkbox" class="form-check-input" id="remember" wire:model="remember">
                             <label class="form-check-label" for="remember">Ingat saya</label>
                         </div>
                         @if (Route::has('password.request'))
                             <a href="{{ route('password.request') }}">Lupa kata sandi?</a>
                         @endif
                     </div>

                     <button type="submit" class="btn btn-masuk w-100" wire:loading.attr="disabled"
                         wire:target="login">
                         <span wire:loading.remove wire:target="login">Masuk</span>
                         <span wire:loading wire:target="login">Memproses...</span>
                     </button>
                 </form>
             </div>
         </main>

     </div>
 </div>

 <script>
     const toggle = document.getElementById('togglePassword');
     const password = document.getElementById('password');

     toggle.addEventListener('click', () => {
         const hidden = password.type === 'password';
         password.type = hidden ? 'text' : 'password';
         toggle.textContent = hidden ? 'Sembunyikan' : 'Tampilkan';
     });
 </script>
