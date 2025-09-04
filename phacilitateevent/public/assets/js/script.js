// Sticky Navbar Scroll Animation
window.addEventListener('scroll', function () {
    const navbar = document.querySelector('.navbar');
    if (window.scrollY > 50) {
        navbar.classList.add('header-sticky');
    } else {
        navbar.classList.remove('header-sticky');
    }
});

// Gallery Popup Functions
const fullimgbox = document.getElementById("fullimgbox");
const fullimg = document.getElementById("fullimg");

function openfullimg(pic) {
    fullimgbox.style.display = "flex";
    fullimg.src = pic;
}

function closefullimg() {
    fullimgbox.style.display = "none";
}

jQuery(document).ready(function ($) {
    // Smooth scrolling for navbar links with offset for fixed navbar
    $('a[href*="#"]').not('[href="#"]').click(function (event) {
        event.preventDefault();
        const target = $(this.hash);
        if (target.length) {
            const navbarHeight = $('.navbar').outerHeight() || 0;
            $('html, body').animate({
                scrollTop: target.offset().top - navbarHeight - 20
            }, 800);
            if ($('.mobile-menu').hasClass('open')) {
                $('.mobile-menu').removeClass('open');
                $('.navbar-toggler-icon').show();
                $('.fa-xmark').hide();
            }
        }
    });

    // Mobile menu toggle
    $('.menu-toggle').on('click', function () {
        $('.mobile-menu').addClass('open');
        $('.menu-toggle .fa-bars').hide();
        $('.menu-close .fa-xmark').show();
    });

    $('.menu-close').on('click', function () {
        $('.mobile-menu').removeClass('open');
        $('.menu-toggle .fa-bars').show();
        $('.menu-close .fa-xmark').hide();
    });

    // Preloader
    $(window).on("load", function () {
        $(".preloader").fadeOut();
    });

    if ($(".preloader").length > 0) {
        $(".preloaderCls").each(function () {
            $(this).on("click", function (e) {
                e.preventDefault();
                $(".preloader").css("display", "none");
            });
        });
    }
});

// Quiz page
document.addEventListener('DOMContentLoaded', function () {
    if (!quizData || !Array.isArray(quizData) || quizData.length === 0) {
        const quizCard = document.querySelector(".quiz-card");
        quizCard.innerHTML = `
            <div class="card-body text-center">
                <h3>No Questions Available</h3>
                <p>No questions found for this event.</p>
                <a href="/quiz/${eventCode}" class="btn btn-primary mt-3">Back to Quiz</a>
            </div>
        `;
        return;
    }

    let currentQuestion = 0;
    let selectedAnswers = new Array(quizData.length).fill(null);

    const questionText = document.getElementById("questionText");
    const optionList = document.getElementById("optionList");
    const nextBtn = document.getElementById("nextBtn");
    const prevBtn = document.getElementById("prevBtn");
    const currentQuestionSpan = document.getElementById("currentQuestion");
    const totalQuestionsSpan = document.getElementById("totalQuestions");
    const progressBar = document.getElementById("progressBar");

    async function fetchPreviousAnswer(questionIndex) {
        try {
            const response = await fetch(`/quiz/answer/${quizData[questionIndex].id}`);
            if (response.status === 401) {
                alert('Session expired. Please log in again.');
                window.location.href = '/customer/login';
                return null;
            }
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            const data = await response.json();
            return data.option || null;
        } catch (error) {
            console.error('Error fetching previous answer:', error);
            return null;
        }
    }

    async function saveAnswer(questionIndex, option) {
        try {
            const csrfToken = document.querySelector('meta[name="csrf-token"]');
            if (!csrfToken) throw new Error('CSRF token not found');

            const response = await fetch(`/quiz/${eventCode}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken.content
                },
                body: JSON.stringify({
                    question_id: quizData[questionIndex].id,
                    option: option
                })
            });

            const data = await response.json();
            if (response.status === 401) {
                alert('Session expired. Please log in again.');
                window.location.href = '/customer/login';
                return;
            }
            if (!data.success) {
                throw new Error(data.message || 'Failed to save answer');
            }
            console.log(data.message);
        } catch (error) {
            console.error('Error saving answer:', error);
            alert('An error occurred while saving your answer: ' + error.message);
        }
    }

    async function showQuestion() {
        const q = quizData[currentQuestion];
        const quizCard = document.querySelector(".quiz-card");
        quizCard.classList.add('loading');

        questionText.innerText = q.question;
        optionList.innerHTML = "";
        nextBtn.disabled = true;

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

        const previousAnswer = await fetchPreviousAnswer(currentQuestion);
        selectedAnswers[currentQuestion] = previousAnswer;

        if (previousAnswer) {
            const input = document.querySelector(`input[name="option"][value="${previousAnswer}"]`);
            if (input) {
                input.checked = true;
                nextBtn.disabled = false;
            }
        }

        prevBtn.style.display = currentQuestion > 0 ? "inline-block" : "none";

        if (currentQuestion === quizData.length - 1) {
            nextBtn.textContent = "Submit";
            nextBtn.classList.remove("btn-primary");
            nextBtn.classList.add("btn-success");
        } else {
            nextBtn.textContent = "Next";
            nextBtn.classList.remove("btn-success");
            nextBtn.classList.add("btn-primary");
        }

        document.querySelector(".quiz-card").scrollIntoView({
            behavior: "smooth",
            block: "start"
        });
        quizCard.classList.remove('loading');
    }

    nextBtn.addEventListener("click", async () => {
        if (selectedAnswers[currentQuestion] !== null) {
            await saveAnswer(currentQuestion, selectedAnswers[currentQuestion]);
        }

        if (currentQuestion < quizData.length - 1) {
            currentQuestion++;
            await showQuestion();
        } else {
            const answers = quizData.map((q, index) => ({
                question_id: q.id,
                option: selectedAnswers[index]
            }));

            try {
                const csrfToken = document.querySelector('meta[name="csrf-token"]');
                if (!csrfToken) throw new Error('CSRF token not found');

                const response = await fetch('/quiz/submit', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken.content
                    },
                    body: JSON.stringify({ answers })
                });

                const data = await response.json();
                if (response.status === 401) {
                    alert('Session expired. Please log in again.');
                    window.location.href = '/customer/login';
                    return;
                }
                if (!data.success) {
                    throw new Error(data.message || 'Failed to submit quiz');
                }

                const quizCard = document.querySelector(".quiz-card");
                quizCard.innerHTML = `
                    <div class="card-body text-center">
                        <h3>Quiz Completed!</h3>
                        <p>Your score: ${data.score} out of ${quizData.length}</p>
                        <p>${(data.score / quizData.length * 100).toFixed(2)}%</p>
                        <a href="/quiz/${eventCode}" class="btn btn-primary mt-3">Back to Quiz</a>
                    </div>
                `;
            } catch (error) {
                console.error('Error submitting quiz:', error);
                alert('An error occurred while submitting the quiz: ' + error.message);
            }
        }
    });

    prevBtn.addEventListener("click", async () => {
        if (currentQuestion > 0) {
            if (selectedAnswers[currentQuestion] !== null) {
                await saveAnswer(currentQuestion, selectedAnswers[currentQuestion]);
            }
            currentQuestion--;
            await showQuestion();
        }
    });

    showQuestion();
});