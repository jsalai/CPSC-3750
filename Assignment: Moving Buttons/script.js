document.addEventListener("DOMContentLoaded", function () {
    const viewingArea = document.getElementById("viewingArea");
    const makeButton = document.getElementById("makeButton");
    const moveButton = document.getElementById("moveButton");
    const colorSelect = document.getElementById("colorSelect");
    const totalSumDisplay = document.getElementById("totalSum");

    let buttons = [];
    let totalSum = 0;
    let moveInterval = null;

    function getRandomNumber(min, max) {
        return Math.floor(Math.random() * (max - min + 1)) + min;
    }

    function createButton() {
        let color = colorSelect.value;
        let num = getRandomNumber(1, 99);
        let btn = document.createElement("button");
        btn.className = "movableButton";
        btn.style.backgroundColor = color;
        btn.innerText = num;

        // Ensure the button stays within the viewing area
        let maxX = viewingArea.clientWidth - 50;
        let maxY = viewingArea.clientHeight - 50;
        btn.style.left = `${getRandomNumber(0, maxX)}px`;
        btn.style.top = `${getRandomNumber(0, maxY)}px`;

        btn.addEventListener("click", function () {
            btn.style.backgroundColor = colorSelect.value;
            totalSum += num;
            totalSumDisplay.innerText = totalSum;
        });

        viewingArea.appendChild(btn);
        buttons.push(btn);
    }

    function moveButtons() {
        if (moveInterval) {
            clearInterval(moveInterval);
            moveInterval = null;
            moveButton.innerText = "MOVE";
            return;
        }

        moveButton.innerText = "PAUSE";

        moveInterval = setInterval(() => {
            buttons.forEach(btn => {
                let newX = parseInt(btn.style.left) + getRandomNumber(-10, 10);
                let newY = parseInt(btn.style.top) + getRandomNumber(-10, 10);

                // Keep buttons inside the viewing area
                if (newX < 0) newX = 0;
                if (newY < 0) newY = 0;
                if (newX > viewingArea.clientWidth - 50) newX = viewingArea.clientWidth - 50;
                if (newY > viewingArea.clientHeight - 50) newY = viewingArea.clientHeight - 50;

                btn.style.left = `${newX}px`;
                btn.style.top = `${newY}px`;
            });
        }, 200);
    }

    makeButton.addEventListener("click", createButton);
    moveButton.addEventListener("click", moveButtons);
});
