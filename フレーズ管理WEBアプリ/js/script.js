
const copyButtons = document.querySelectorAll('.copy-btn');

copyButtons.forEach(button => {
  button.addEventListener('click', () => {
    const phrase = button
      .closest('.history-item')
      .querySelector('.phrase-text')
      .textContent;

    
    navigator.clipboard.writeText(phrase)
      .then(() => {
        alert('コピー完了！');
      })
      .catch(() => {
        alert('コピーに失敗しました');
      });
  });
});
