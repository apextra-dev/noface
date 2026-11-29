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