<div class="fixed pop-up-form bottom-12 right-5 z-80" id="pop-up">
    <a class="group">
        <button class="bg-primary/40 text-space-vagues px-4 py-4 rounded-full shadow-lg  transition flex items-center">
            <i class="fa-solid fa-comments"></i>
            <div
                class="w-fit max-w-0 h-fit whitespace-nowrap overflow-hidden group-hover:pl-2 group-hover:max-w-xs transition-all duration-1000 ease-in-out">
                <span class="text-shadow-sm">Get a Quote</span>
            </div>

        </button>
    </a>
</div>
<div class="inset-0 fixed z-60 h-full w-full bg-black/60 hidden" id="overlay">
    <div id="pop-up-form" class="fixed top-1/2 xl:right-1/2 transform xl:translate-x-1/2 -translate-y-1/2 
            bg-white rounded-sm shadow-lg w-11/12 
            md:w-8/12 xl:w-6/12 z-50 transition-all duration-700 ease-out flex">
        <div class="hidden md:block overflow-hiddenj w-1/2">
            <img src="assets/index_images/why.jpg" alt="" class="w-full h-full object-cover">
        </div>
        <div class="p-6 w-full md:w-1/2">

            <form action="pop-up-mail.php" method="post" id="contactForm" class="">
                <div class="flex items-center justify-between">
                    <h2 class="text-2xl font-medium text-space-vagues">GET IN TOUCH</h2>
                    <button type="button" id="closeBtn"
                        class=" hover:text-primary text-space-vagues text-2xl font-bold hover:rotate-90 transition-all duration-500"
                        aria-label="Close">&times;</button>
                </div>
                <div class="flex flex-col mt-4">
                    <label for="name" class="text-sm pb-0.5 pl-0.5 text-gray-400">Name</label>
                    <input type="text" id="name" name="name" required
                        class="border rounded-md px-3 py-1.5  placeholder:text-sm placeholder:text-gray-300 outline-0 border-gray-200" />
                </div>
                <div class="flex flex-col mt-2">
                    <label for="email" class="text-sm pb-0.5 pl-0.5 text-gray-400">Email</label>
                    <input type="email" id="email" name="email" required
                        class="border rounded-md px-3 py-1.5  placeholder:text-sm placeholder:text-gray-300 outline-0 border-gray-200" />
                </div>
                <div class="flex flex-col mt-2">
                    <label for="phone" class="text-sm pb-0.5 pl-0.5 text-gray-400">Mobile No.</label>
                    <input type="text" id="phone" name="phone" inputmode="numeric" pattern="[0-9]*"
                        oninput="this.value = this.value.replace(/[^0-9]/g, '')" maxlength="10" required
                        class="border rounded-md px-3 py-1.5  placeholder:text-sm placeholder:text-gray-300 outline-0 border-gray-200" />
                </div>
                <div class="flex flex-col mt-2">
                    <label for="subject" class="text-sm pb-0.5 pl-0.5 text-gray-400">Subject</label>
                    <input type="text" id="subject" name="subject" required
                        class="border rounded-md px-3 py-1.5  placeholder:text-sm placeholder:text-gray-300 outline-0 border-gray-200" />
                </div>
                <div class="flex flex-col mt-2">
                    <label for="message" class="text-sm pb-0.5 pl-0.5 text-gray-400">Message</label>
                    <textarea id="message" name="message" rows="4" required
                        class="border rounded-md px-3 py-1.5  placeholder:text-sm placeholder:text-gray-300 outline-0 border-gray-200"></textarea>
                </div>
                <button class="mt-4 px-6 lg:px-8 py-3 w-full border border-gray-200 btn btn-dark order-1 lg:order-0">
                    <span class="z-10 relative text-xs lg:text-base font-light">Submit</span>
                </button>
                <div id="errorMsg" style="color:red; margin-top:10px;"></div>
            </form>
        </div>
    </div>
</div>
<script>
    document.addEventListener("DOMContentLoaded", function () {
        const overlay = document.getElementById("overlay");
        const popupTrigger = document.getElementById("pop-up"); // Renamed 'popup' to 'popupTrigger' for clarity
        const popUpForm = document.getElementById("pop-up-form");
        const nameInput = document.getElementById("name");
        const closeBtn = document.getElementById("closeBtn");

        // --- Helper Function for Modal State ---
        function toggleModal(open) {
            if (open) {
                // Open the modal
                overlay.classList.remove("hidden");// Standardized transform
                document.body.style.overflow = "hidden";

                // A11y: Set focus to the first input
                // nameInput.focus();
            } else {
                // Close the modal
                overlay.classList.add("hidden");
                document.body.style.overflow = "auto";
            }
        }

        // --- 1. Initial Timed Pop-up ---
        setTimeout(function () {
            if (window.location.pathname !== '/edifice/edifice/index.php' && window.location.pathname !== '/edifice/edifice/') {
                return;
            }
            if (overlay.classList.contains("hidden")) {
                toggleModal(true);
            }
        }, 3000);

        // --- 2. Button Click Handler ---
        popupTrigger.addEventListener('click', (e) => {
            e.preventDefault(); // Prevent default link behavior
            const isHidden = overlay.classList.contains("hidden");
            toggleModal(isHidden);
        });

        // --- 3. Close Handlers ---

        // Close when clicking the dark overlay
        overlay.addEventListener('click', (e) => {
            // Ensure the click was directly on the overlay, not the form itself
            if (e.target === overlay) {
                toggleModal(false);
            }
        });
        closeBtn.addEventListener('click', () => {
            toggleModal(false);
        });

        // A11y: Close when pressing the ESC key
        document.addEventListener('keydown', (e) => {
            // Check if the modal is open and the key pressed is Escape (key code 27 is deprecated, use 'Escape')
            if (!overlay.classList.contains("hidden") && e.key === 'Escape') {
                toggleModal(false);
                // Return focus to the trigger button if it was the last focused element before the form opened
                popupTrigger.focus();
            }
        });
    });

    document.getElementById("contactForm").addEventListener("submit", function (e) {
        let errors = [];

        const name = document.getElementById("name").value.trim();
        const email = document.getElementById("email").value.trim();
        const phone = document.getElementById("phone").value.trim();
        const subject = document.getElementById("subject").value.trim();
        const message = document.getElementById("message").value.trim();

        // Name validation
        if (name.length < 3) {
            errors.push("Name must be at least 3 characters.");
        }

        // Email validation
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailRegex.test(email)) {
            errors.push("Please enter a valid email.");
        }

        // Phone number validation (10 digits)
        if (phone.length !== 10) {
            errors.push("Mobile number must be exactly 10 digits.");
        }

        // Subject
        if (subject.length < 3) {
            errors.push("Subject must be at least 3 characters.");
        }

        // Message
        if (message.length < 5) {
            errors.push("Message must be at least 5 characters.");
        }

        // Display errors
        if (errors.length > 0) {
            e.preventDefault();
            document.getElementById("errorMsg").innerHTML = errors.join("<br>");
        }
    });



</script>