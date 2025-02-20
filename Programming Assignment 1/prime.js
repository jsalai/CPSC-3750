// Janani Salai
// February 20, 2025
// CPSC 3750
// Programming Exam 1
// Grade level A

document.getElementById("startButton").addEventListener("click",  generateLists);
document.getElementById("darkModeToggle").addEventListener("click", toggleDarkMode);
document.querySelectorAll(".sumButton").forEach(button => {
    button.addEventListener("click", calculateSum);
});
let isDarkMode = false;

// Check if number is prime
function isPrime(num) {
    if (num < 2) return false;
    for (let i = 2; i <= Math.sqrt(num); i++) {
        if (num % i === 0) return false;
    }

    return true;
}

// Generate prime/non-prime lists
function generateLists() {
    const input = document.getElementById("numberInput").value;
    const limit = parseInt(input);

    if (isNaN(limit) || limit < 1) {
        alert("Please enter a valid positive integer.");

        return;
    }

    const primes = [];
    const nonPrimes = [];
    for (let i = 1; i <= limit; i++) {
        if (isPrime(i)) {
            primes.push(i);
        } else {
            nonPrimes.push(i);
        }
    }

    displayLists(primes, nonPrimes);
}

// Display lists
function displayLists(primes, nonPrimes) {
    const primeList = document.getElementById("primeList");
    const nonPrimeList = document.getElementById("nonPrimeList");

    primeList.innerHTML = primes.map(num => `<li>${num}</li>`).join("");
    nonPrimeList.innerHTML =  nonPrimes.map(num => `<li>${num}</li>`).join("");

    nonPrimeList.querySelectorAll("li").forEach(li => {
        li.addEventListener("mouseover", () => {
            const num = parseInt(li.textContent);
            const divisors = getDivisors(num);
            li.title = `Divisors: ${divisors.join(", ")}`;
        });
    });
}

// Get divisors of number
function getDivisors(num) {
    const divisors = [];
    for (let i = 1; i <= num; i++) {
        if (num % i === 0) {
            divisors.push(i);
        }
    }

    return divisors;
}

// Calculate sum of a list
function calculateSum(event) {
    const listId = event.target.getAttribute("data-list");
    const listItems = document.getElementById(listId).querySelectorAll("li");
    const sum = Array.from(listItems).reduce((acc, li) =>  acc +parseInt(li.textContent), 0);
    event.target.textContent = `SUM: ${sum}`;
}

// Toggle dark/light mode
function toggleDarkMode() {
    const body = document.body;
    body.classList.toggle("dark-mode");
    isDarkMode = !isDarkMode;
}
