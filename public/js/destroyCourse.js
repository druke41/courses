document.querySelectorAll('.delete-button').forEach(button => {
  button.addEventListener('click', function () {
    const id = this.getAttribute('data-id');

    if (!confirm('Вы уверены, что хотите удалить этот курс?')) {
      return;
    }

    fetch(`/course/${id}`, {
      method: 'DELETE',
      headers: {
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
        'Accept': 'application/json',
      },
    })
    .then(response => {
      if (response.ok) {
        const courseElement = document.getElementById(`course-${id}`);
        if (courseElement) {
          courseElement.remove();
        }

        const singleMessage = document.querySelector('.course-delete-message');
        if (singleMessage) {
          singleMessage.textContent = 'Курс успешно удалён!';
          alert('Курс успешно удалён!');
          setTimeout(() => {
            window.history.back();
          }, 100);
        }

        const remaining = document.querySelectorAll('article.course_item');
        if (remaining.length === 0) {
          const listMessage = document.querySelector('.no-course-message');
          if (listMessage) {
            listMessage.textContent = 'Курсы на данном языке ещё не добавлены';
          }
        }

      } else {
        alert('Ошибка при удалении курса.');
      }
    })
    .catch(error => {
      console.error(error);
      alert('Ошибка при удалении.');
    });
  });
});
