<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center justify-center rounded-full bg-[#724B39] px-5 py-3 text-sm font-semibold text-[#F8EFE6] shadow-lg shadow-[#724B39]/30 hover:bg-[#CF9D7B] focus:outline-none focus:ring-2 focus:ring-[#A67C52]/30 transition ease-in-out duration-150']) }}>
    {{ $slot }}
</button>
