const questions = [
    ["An email says your college login expires today. What do you do?",
        ["Follow its sign-in link", "Open the college portal from a bookmark", "Reply with my password"], 1,
        "A bookmark lets you check the warning without trusting the link."],
    ["What is a good way to manage passwords?",
        ["Use a password manager for unique passwords", "Reuse one long password", "Add the year to my name"], 0,
        "Unique passwords limit the damage if one account is compromised."],
    ["You receive a sign-in approval request you did not initiate. What next?",
        ["Approve it once", "Send the code to a friend", "Deny it and check account activity"], 2,
        "An unexpected request could mean someone else is trying to sign in."],
    ["Where should you check for an operating system update?",
        ["A pop-up ad", "The device settings", "An email attachment"], 1,
        "Use the built-in updater to get security fixes."],
    ["You step away from a shared study desk. What should you do first?",
        ["Lock the screen", "Minimise the browser", "Mute the laptop"], 0,
        "Locking your screen prevents others from using your open session."]
];
const quiz = document.querySelector("#quiz");
const find = selector => quiz.querySelector(selector);
let index = 0, score = 0, checked = false;

function showQuestion() {
    checked = false;
    find("progress").value = index;
    find("#count").textContent = "Question " + (index + 1) + " of " + questions.length;
    find("legend").textContent = questions[index][0];
    find("#choices").innerHTML = questions[index][1].map((answer, i) =>
        '<label><input required type="radio" name="answer" value="' + i + '">' + answer + '</label>'
    ).join("");
    find("[role=status]").textContent = "";
    find("button").textContent = "Check answer";
}

quiz.addEventListener("submit", event => {
    event.preventDefault();
    if (index === questions.length) {
        index = score = 0;
        showQuestion();
    } else if (checked) {
        index++;
        if (index === questions.length) {
            find("#count").textContent = "Quiz complete";
            find("legend").textContent = "You scored " + score + " out of " + questions.length;
            find("#choices").innerHTML = '<a href="learn.html">Review the lessons</a>';
            find("[role=status]").textContent = score === questions.length ? "Every answer was correct!" : "Revisit the topics and try again.";
            find("button").textContent = "Try again";
        } else showQuestion();
    } else {
        const [, answers, correct, explanation] = questions[index];
        const right = Number(find(":checked").value) === correct;
        if (right) score++;
        quiz.querySelectorAll("input").forEach(input => input.disabled = true);
        find("#choices").children[correct].classList.add("correct");
        find("[role=status]").textContent = (right ? "Correct! " : "Answer: " + answers[correct] + ". ") + explanation;
        find("progress").value = index + 1;
        find("button").textContent = index === questions.length - 1 ? "See results" : "Next question";
        checked = true;
        return;
    }
    find("legend").focus();
});
showQuestion();
