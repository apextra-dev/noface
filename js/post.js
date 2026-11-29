let commentInput = document.getElementById('post-window-input-comment');
let sendCommentBtn = document.getElementById('post-window-send-comment-btn');
let limitText = document.getElementById('post-window-comment-limit');

const inputLimit = 800;

let currentSymbolsCount;

commentInput.addEventListener(('input'), () => {
    currentSymbolsCount = commentInput.value.trim().length;
    limitText.textContent = currentSymbolsCount + '/' + inputLimit;

    if(commentInput.value.trim() === '') {
        sendCommentBtn.disabled = true;
    }
    if(currentSymbolsCount > inputLimit) {
        sendCommentBtn.disabled = true;
    }

    else if(!(commentInput.value.trim() === '') && !(currentSymbolsCount > inputLimit)) {
        sendCommentBtn.disabled = false;
    }
});

let comments = document.querySelectorAll('#post-window-comment-list article');
let totalComments = comments.length;
let loadMoreBtn = document.getElementById('post-window-load-more-btn');

let visibleCount = 10;
const step = 10;

function updateCommentsVisibility() {
    comments.forEach((article, index) => {
        article.style.display = index < visibleCount ? "flex" : "none"; 
    });

    if(visibleCount >= totalComments) {
        loadMoreBtn.style.display = "none";
    }
}

updateCommentsVisibility();

loadMoreBtn.addEventListener(('click'), () => {
    visibleCount += step;
    updateCommentsVisibility();
});