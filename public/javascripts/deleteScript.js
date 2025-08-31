document.querySelectorAll('.delete-button').forEach(button => {
    button.addEventListener('click', function() {
      const id = this.getAttribute('data-id');

      if (!confirm('Вы уверены, что хотите удалить эту статью?')) {
        return;
      }

      fetch(`/statya/${id}`, {
          method: 'DELETE',
          headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json',
          },
        })
        .then(response => {
          if (response.ok) {
            document.getElementById('statya-' + id).remove();
          } else {
            alert('Ошибка при удалении статьи.');
          }
        })
        .catch(error => {
          console.error(error);
          alert('Ошибка при удалении.');
        });
    });
  });