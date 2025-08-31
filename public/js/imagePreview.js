document.getElementById('imageInput').addEventListener('change', function(event) {
    const file = event.target.files[0];
    const fileNameElement = document.getElementById('fileName');
    const fileErrorElement = document.getElementById('fileError');

    fileErrorElement.style.display = 'none';

    if (file) {

        if (file.size > 2 * 1024 * 1024) {
            fileErrorElement.textContent = 'Файл слишком большой. Максимальный размер — 2 МБ';
            fileErrorElement.style.display = 'block';
            event.target.value = '';
            fileNameElement.textContent = 'Файл не выбран';
            fileNameElement.style.color = '#666';
            return;
        }

        if (!file.type.startsWith('image/')) {
            fileErrorElement.textContent = 'Файл должен быть изображением';
            fileErrorElement.style.display = 'block';
            event.target.value = '';
            fileNameElement.textContent = 'Файл не выбран';
            fileNameElement.style.color = '#666';
            return;
        }

        fileNameElement.textContent = file.name;
        fileNameElement.style.color = '#2e7d32';
        fileNameElement.style.fontWeight = '500';
    } else {
        fileNameElement.textContent = 'Файл не выбран';
        fileNameElement.style.color = '#666';
        fileNameElement.style.fontWeight = 'normal';
    }
});
