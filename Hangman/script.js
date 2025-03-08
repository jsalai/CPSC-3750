const wordDisplay = document.getElementById("word-display");
const letterGrid = document.getElementById("letter-grid");
const message = document.getElementById("message");
const gallowsImage = document.getElementById("gallows-image");
const restartButton = document.getElementById("restart-button");
const cheatModeCheckbox = document.getElementById("cheat-mode");

let word = "";
let guessedLetters = [];
let wrongGuesses = 0;
const maxWrongGuesses = 6;

// List of words for the game
const words = ["javascript", "hangman", "programming", "computer", "algorithm"];

// Initialize the game
function initGame() {
  word = words[Math.floor(Math.random() * words.length)];
  guessedLetters = [];
  wrongGuesses = 0;
  gallowsImage.src = "gallows0.png";
  message.textContent = "";
  updateWordDisplay();
  createLetterGrid();
  if (cheatModeCheckbox.checked) {
    alert(`Cheat Mode: The word is "${word}"`);
  }
}

// Update the word display with guessed letters
function updateWordDisplay() {
  const displayWord = word
    .split("")
    .map((letter) => (guessedLetters.includes(letter) ? letter : "_"))
    .join(" ");
  wordDisplay.textContent = displayWord;

  if (!displayWord.includes("_")) {
    message.textContent = "Congratulations! You won!";
    disableLetterGrid();
  }
}

// Create the letter grid
function createLetterGrid() {
  letterGrid.innerHTML = "";
  for (let i = 0; i < 26; i++) {
    const letter = String.fromCharCode(65 + i).toLowerCase();
    const button = document.createElement("button");
    button.textContent = letter;
    button.addEventListener("click", () => guessLetter(letter));
    letterGrid.appendChild(button);
  }
}

// Handle letter guesses
function guessLetter(letter) {
  if (guessedLetters.includes(letter)) return;

  guessedLetters.push(letter);
  const letterButtons = letterGrid.querySelectorAll("button");
  letterButtons.forEach((button) => {
    if (button.textContent === letter) {
      button.disabled = true;
    }
  });

  if (!word.includes(letter)) {
    wrongGuesses++;
    gallowsImage.src = `gallows${wrongGuesses}.png`;
    if (wrongGuesses === maxWrongGuesses) {
      message.textContent = `Game Over! The word was "${word}".`;
      disableLetterGrid();
    }
  }

  updateWordDisplay();
}

// Disable the letter grid
function disableLetterGrid() {
  const letterButtons = letterGrid.querySelectorAll("button");
  letterButtons.forEach((button) => (button.disabled = true));
}

// Restart the game
restartButton.addEventListener("click", initGame);

// Start the game
initGame();
