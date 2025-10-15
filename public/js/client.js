$(document).ready(function() {

  $('#registerBtn').click(function() {
    $.ajax({
      url: '/api/register',
      method: 'POST',
      contentType: 'application/json',
      data: JSON.stringify({
        username: $('#username').val(),
        password: $('#password').val()
      }),
      success: function(res) {
        $('#message').text('Регистрация успешна!');
        setTimeout(() => window.location.href = '/login', 1500);
      },
      error: function(xhr) {
        const err = JSON.parse(xhr.responseText);
        $('#message').text(err.error || 'Ошибка регистрации');
      }
    });
  });

  $('#loginBtn').click(function() {
    $.ajax({
      url: '/auth/login',
      method: 'POST',
      contentType: 'application/json',
      data: JSON.stringify({
        username: $('#username').val(),
        password: $('#password').val()
      }),
      success: function(res) {
        //localStorage.setItem('user', JSON.stringify(res.user));
        window.location.href = '/dashboard';
      },
      error: function(xhr) {
        const err = JSON.parse(xhr.responseText);
        $('#message').show();
        $('#message').text(err.error || 'Ошибка входа');
      }
    });
  });

});
  