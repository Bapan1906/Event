// Sticky Navbar Scroll Animation
window.addEventListener('scroll', function () {
  const navbar = document.querySelector('.navbar');
  if (window.scrollY > 50) {
    navbar.classList.add('header-sticky');
  } else {
    navbar.classList.remove('header-sticky');
  }
});
// Sticky Navbar Scroll Animation end 


var fullimgbox = document.getElementById("fullimgbox");
var fullimg = document.getElementById("fullimg");
// var galleryContent = document.getElementById("gallaryContent");

function openfullimg(pic) {
  fullimgbox.style.display = "flex";
  fullimg.src = pic;
}
function openfullimg(pic) {
  fullimgbox.style.display = "flex";
  fullimg.src = pic;
}
// function openfullimg(pic1){
//   fullimgbox.style.display = "flex";  
//   galleryContent.src = pic1;
// }
function closefullimg() {
  fullimgbox.style.display = "none";
}


// Quiz page

  const quizData = [
            {
                question: "What does HTML stand for?",
                options: [
                    "HyperText Markup Language",
                    "Hyperlinks and Text Markup Language",
                    "Home Tool Markup Language",
                    "Hyper Transfer Marking Logic"
                ],
                answer: "HyperText Markup Language"
            },
            {
                question: "Why is CSS used?",
                options: [
                    "To design websites",
                    "To build databases",
                    "To compile code",
                    "To edit images"
                ],
                answer: "To design websites"
            },
            {
                question: "What type of language is JavaScript?",
                options: [
                    "Server-side",
                    "Markup",
                    "Client-side",
                    "Database"
                ],
                answer: "Client-side"
            }
        ];

        let currentQuestion = 0;
        const questionText = document.getElementById("questionText");
        const optionList = document.getElementById("optionList");
        const nextBtn = document.getElementById("nextBtn");
        const prevBtn = document.getElementById("prevBtn");
        const currentQuestionSpan = document.getElementById("currentQuestion");
        const totalQuestionsSpan = document.getElementById("totalQuestions");
        const progressBar = document.getElementById("progressBar");

        let selectedAnswers = new Array(quizData.length).fill(null);

        function showQuestion() {
            const q = quizData[currentQuestion];
            questionText.innerText = q.question;
            optionList.innerHTML = "";
            nextBtn.disabled = true;

            // Update progress indicators
            currentQuestionSpan.textContent = currentQuestion + 1;
            totalQuestionsSpan.textContent = quizData.length;
            progressBar.style.width = `${((currentQuestion + 1) / quizData.length) * 100}%`;

            q.options.forEach(option => {
                const div = document.createElement("div");
                div.className = "form-check mb-2";

                const input = document.createElement("input");
                input.className = "form-check-input";
                input.type = "radio";
                input.name = "option";
                input.value = option;
                input.id = option;

                if (selectedAnswers[currentQuestion] === option) {
                    input.checked = true;
                    nextBtn.disabled = false;
                }

                input.addEventListener("change", () => {
                    selectedAnswers[currentQuestion] = option;
                    nextBtn.disabled = false;
                });

                const label = document.createElement("label");
                label.className = "form-check-label";
                label.htmlFor = option;
                label.textContent = option;

                div.appendChild(input);
                div.appendChild(label);
                optionList.appendChild(div);
            });

            prevBtn.style.display = currentQuestion > 0 ? "inline-block" : "none";
        }

        nextBtn.addEventListener("click", () => {
            if (currentQuestion < quizData.length - 1) {
                currentQuestion++;
                showQuestion();
            }
        });

        prevBtn.addEventListener("click", () => {
            if (currentQuestion > 0) {
                currentQuestion--;
                showQuestion();
            }
        });

        showQuestion();