function handleSlotClick(slotId, floorNumber) {
    const slotEl = document.querySelector(`.slot[data-id='${slotId}']`);
    const modal = document.getElementById("modal");
    const modalTitle = document.getElementById("modal-title");
    const vehicleInput = document.getElementById("vehicle-number");
    const ownerInput = document.getElementById("owner-name");

    // Decide Check-In or Check-Out
    if (slotEl.classList.contains("occupied")) {
        modalTitle.textContent = "Check-Out";
        vehicleInput.style.display = "none";
        ownerInput.style.display = "none";
    } else {
        modalTitle.textContent = "Check-In";
        vehicleInput.style.display = "block";
        ownerInput.style.display = "block";
        vehicleInput.value = "";
        ownerInput.value = "";
    }

    modal.style.display = "flex";

    // Confirm button
    document.getElementById("confirm-btn").onclick = async function () {
        const action = modalTitle.textContent === "Check-In" ? "book" : "checkout";
        const vehicle = vehicleInput.value.trim();
        const owner = ownerInput.value.trim();

        // ✅ Validation for Check-In
        if (action === "book" && (!vehicle || !owner)) {
            showMessage("❌ Please fill Vehicle Number and Owner Name!", "error");
            return;
        }

        const url = action === "book" ? "/book" : "/checkout";

        try {
            const response = await fetch(url, {
                method: "POST",
                headers: { "Content-Type": "application/json" },
                body: JSON.stringify({
    slot_id: slotId,
    floor: floorNumber,   // ✅ include floor info
    vehicle,
    owner
})

            });

            const text = await response.text();
console.log("Server raw response:", text);

console.log(text);

            if (!response.ok) {
                showMessage(`❌ ${data.message || "Something went wrong"}`, "error");
                return;
            }

           if (action === "book") {
            animateCarToSlot(slotEl, floorNumber, () => {
                slotEl.classList.add("occupied");
                slotEl.innerHTML = "🚗";
                showMessage("✅ Slot booked successfully", "success");
                updateCounters();
            });
        } else {
            slotEl.classList.remove("occupied");
            slotEl.innerHTML = "🅿️";
            showMessage("🅿️ Slot checked out", "success");
            updateCounters();
        }

            modal.style.display = "none";

        } catch (err) {
            console.error(err);
            showMessage("❌ Network error", "error");
        }
    };

    // Cancel button
    document.getElementById("cancel-btn").onclick = function () {
        modal.style.display = "none";
    };
}



// Update slot counters
function updateCounters() {
    const slots = document.querySelectorAll(".slot");
    const total = slots.length;
    let filled = 0;

    slots.forEach(slot => {
        if (slot.classList.contains("occupied")) filled++;
    });

    document.getElementById("filled-count").textContent = filled;
    document.getElementById("empty-count").textContent = total - filled;
    document.getElementById("total-count").textContent = total;
}

// Switch floors
function switchFloor(floorNumber) {
    const floors = document.querySelectorAll(".floor");
    floors.forEach(floorEl => {
        floorEl.style.display = floorEl.dataset.floor == floorNumber ? "block" : "none";
    });
    updateCounters();
}

// Initialize counters on load
document.addEventListener("DOMContentLoaded", () => {
    updateCounters();
});

// Toast notification system
function showMessage(msg, type = "success") {
    const messageBox = document.createElement("div");
    messageBox.className = `toast ${type}`;
    messageBox.textContent = msg;

    // append inside parking-lot instead of body
    const parkingLot = document.getElementById("parking-lot");
    parkingLot.appendChild(messageBox);

    setTimeout(() => {
        messageBox.classList.add("show");
    }, 100);

    setTimeout(() => {
        messageBox.classList.remove("show");
        setTimeout(() => messageBox.remove(), 300);
    }, 3000);
}

function animateCarToSlot(slotEl, floorNumber, callback) {
    const car = document.getElementById(`car-animation-${floorNumber}`);
    if (!car) {
        console.error("❌ Car element not found for floor", floorNumber);
        return;
    }

    const road = slotEl.closest(".parking-layout").querySelector(".road");

    // Reset car
    car.style.display = "block";
    car.style.transition = "none";
    car.style.transform = "rotate(0deg)";

    const roadRect = road.getBoundingClientRect();
    const slotRect = slotEl.getBoundingClientRect();
    const carRect = car.getBoundingClientRect();

    // Start at left side of road (horizontally outside view), centered vertically
    car.style.left = carRect.width + "px";
    car.style.top = roadRect.top + (roadRect.height / 2 - carRect.height) + "px";

    car.offsetHeight; // force reflow

    // Step 1: Move horizontally to align with slot center
    const midX = slotRect.left + (slotRect.width / 2 - carRect.width * 1.75);
    const midY = roadRect.top + (roadRect.height);

    car.style.transition = "left 1.5s linear";
    car.style.left = midX + "px";

    // Step 2: Rotate + move vertically into slot
    setTimeout(() => {
        car.style.transition = "transform 0.4s ease-in-out";
        car.style.transform = "rotate(-90deg)";

        setTimeout(() => {
            car.style.transition = "top 1.2s ease-in-out";
            const targetY = slotRect.top + (slotRect.height / 2 - carRect.height / 2);
            car.style.top = targetY + "px";

            setTimeout(() => {
                car.style.display = "none";
                if (callback) callback();
            }, 1300);
        }, 500);
    }, 1600);
}


