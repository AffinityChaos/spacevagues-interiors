<script>
    document.addEventListener('DOMContentLoaded', () => {
        const fixedIcon = document.getElementById('fixed-icon');

        function toggleIcon() {
            if (window.scrollY > 200) {
                fixedIcon.classList.remove('opacity-0', 'pointer-events-none');
                fixedIcon.classList.add('opacity-100');
            } else {
                fixedIcon.classList.add('opacity-0', 'pointer-events-none');
                fixedIcon.classList.remove('opacity-100');
            }
        }

        toggleIcon();           // run once on initial load
        window.addEventListener('scroll', toggleIcon);

    })
</script>
<div class="fixed bottom-8 left-8 3xl:left-12 z-100 transition-all duration-200" id="fixed-icon">
    <div class="flex flex-col gap-y-4">
        <a href=""
            class="w-10 h-10 3xl:w-14 3xl:h-14 text-2xl 3xl:text-4xl flex justify-center items-center rounded-md bg-[#53cd60] text-white hover:bg-[hsl(126,55%,40%)] transition-all duration-200 ease-in"><i
                class="fa-brands fa-whatsapp"></i></a>
        <a href=""
            class="w-10 h-10 3xl:w-14 3xl:h-14 text-2xl 3xl:text-4xl flex justify-center items-center rounded-md bg-blue-400 text-white hover:bg-blue-500 transition-all duration-200 ease-in"><i
                class="fa-solid fa-phone"></i></a>

    </div>
</div>