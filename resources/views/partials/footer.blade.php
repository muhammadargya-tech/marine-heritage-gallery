<footer id="kontak" class="bg-[#102d45] text-white">
    <div class="max-w-7xl mx-auto px-5 sm:px-8 py-14 lg:py-16">
        <div class="grid md:grid-cols-2 lg:grid-cols-12 gap-10 lg:gap-12">
            <div class="lg:col-span-5">
                <div class="flex items-center gap-3">
                    <img src="{{ asset('images/watermarked_img_13837284486874836778.webp') }}" alt="Marine Heritage Gallery" class="block h-14 w-[210px] object-contain object-left">
                </div>
                <p class="mt-6 text-white/75 leading-7 max-w-sm">{{ __('messages.footer.tagline') }}</p>
            </div>

            <div class="lg:col-span-3">
                <h3 class="font-serif text-xl mb-5">{{ __('messages.footer.navigation') }}</h3>
                <ul class="space-y-3 text-white/75 text-sm">
                    <li><a href="{{ url('/') }}" class="hover:text-white transition">{{ __('messages.nav.beranda') }}</a></li>
                    <li><a href="{{ route('tentang.index') }}" class="hover:text-white transition">{{ __('messages.nav.tentang_kami') }}</a></li>
                    <li><a href="{{ route('koleksi.index') }}" class="hover:text-white transition">{{ __('messages.nav.koleksi') }}</a></li>
                    <li><a href="{{ route('reservasi.index') }}" class="hover:text-white transition">{{ __('messages.nav.reservasi') }}</a></li>
                    <li><a href="{{ url('/#tata-tertib') }}" class="hover:text-white transition">{{ __('messages.nav.tata_tertib') }}</a></li>
                    <li><a href="{{ url('/#kontak') }}" class="hover:text-white transition">{{ __('messages.nav.kontak') }}</a></li>
                    <li><a href="https://g.co/arts/YkBkZiz1gKJnZRXB9" target="_blank" rel="noopener noreferrer" class="hover:text-white transition">{{ __('messages.footer.virtual_tour') }}</a></li>
                </ul>
            </div>

            <div class="lg:col-span-4">
                <h3 class="font-serif text-xl mb-5">{{ __('messages.footer.contact') }}</h3>
                <ul class="space-y-4 text-white/75 text-sm">
                    <li class="flex gap-3">
                        <svg aria-hidden="true" class="w-5 h-5 mt-0.5 text-white/60 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6"><path stroke-linecap="round" stroke-linejoin="round" d="M12 21s-7-6.2-7-11a7 7 0 1 1 14 0c0 4.8-7 11-7 11Z"/><circle cx="12" cy="10" r="2.7"/></svg>
                        <span>{{ __('messages.hero.address') }}</span>
                    </li>
                    <li class="flex gap-3">
                        <svg aria-hidden="true" class="w-5 h-5 mt-0.5 text-white/60 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6"><path stroke-linecap="round" stroke-linejoin="round" d="M3 7l9 7 9-7"/><rect x="3" y="5" width="18" height="14" rx="2"/></svg>
                        <a href="mailto:info@marineheritage.id" class="hover:text-white transition">info@marineheritage.id</a>
                    </li>
                    <li class="flex gap-3">
                        <svg aria-hidden="true" class="w-5 h-5 mt-0.5 text-white/60 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6"><path stroke-linecap="round" stroke-linejoin="round" d="M22 16.9v3a2 2 0 0 1-2.18 2 19.8 19.8 0 0 1-8.63-3.07A19.5 19.5 0 0 1 5.17 12.8 19.8 19.8 0 0 1 2.11 4.14 2 2 0 0 1 4.09 2h3a2 2 0 0 1 2 1.72c.13 1 .37 1.98.72 2.92a2 2 0 0 1-.45 2.11L8.09 10a16 16 0 0 0 5.91 5.91l1.27-1.27a2 2 0 0 1 2.11-.45c.94.35 1.92.59 2.92.72A2 2 0 0 1 22 16.9Z"/></svg>
                        <a href="tel:+622112345678" class="hover:text-white transition">+62 21 1234 5678</a>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <div class="border-t border-white/10">
        <div class="max-w-7xl mx-auto px-5 sm:px-8 py-5 flex flex-col sm:flex-row items-center justify-between gap-4 text-sm text-white/75">
            <p>&copy; {{ date('Y') }} {{ __('messages.footer.copyright') }}</p>
            <div class="flex flex-wrap items-center justify-center gap-6">
                <a href="{{ route('admin.login') }}" class="hover:text-white transition">{{ __('messages.footer.portal_admin') }}</a>
                <a href="{{ url('/#tata-tertib') }}" class="hover:text-white transition">{{ __('messages.footer.terms') }}</a>
                <a href="{{ url('/#kontak') }}" class="hover:text-white transition">{{ __('messages.footer.privacy') }}</a>
            </div>
        </div>
    </div>
</footer>
