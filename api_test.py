# лаба 15: проверка Backend API без Postman.
# Нужен только Python 3 (дополнительные библиотеки не нужны).
# Запуск: сначала запустите сайт (php artisan serve ...), потом в другом терминале:
#   python3 api_test.py      (в контейнере / Linux)
#   py api_test.py           (на Windows)

import json
import random
import urllib.error
import urllib.request

# адрес сайта
BASE = 'http://localhost:8000/api'

# модератор из UserSeeder (лаба 8): впишите ту же почту, что в UserSeeder
MODERATOR_EMAIL = 'kuzminanastya009@gmail.com'
MODERATOR_PASSWORD = 'moderator123'


def call(method, path, data=None, token=None):
    """Отправляет запрос к API и возвращает (код ответа, JSON ответа)."""
    body = json.dumps(data).encode('utf-8') if data is not None else None
    request = urllib.request.Request(BASE + path, data=body, method=method)
    # просим Laravel всегда отвечать JSON (и ошибки тоже)
    request.add_header('Accept', 'application/json')
    request.add_header('Content-Type', 'application/json')
    if token:
        # токен Sanctum передаётся в заголовке Authorization
        request.add_header('Authorization', 'Bearer ' + token)
    try:
        with urllib.request.urlopen(request) as response:
            return response.status, json.loads(response.read().decode('utf-8') or 'null')
    except urllib.error.HTTPError as error:
        return error.code, json.loads(error.read().decode('utf-8') or 'null')


def show(title, status, answer, expected):
    """Печатает результат одной проверки."""
    mark = 'OK ' if status == expected else 'ОШИБКА'
    text = answer.get('message', '') if isinstance(answer, dict) else ''
    print(f'[{mark}] {title}: код {status} (ожидали {expected}) {text}')


article = {
    'name': 'Статья из API',
    'date': '20.12.2026',
    'preview_image': 'preview.jpg',
    'full_image': 'full.jpeg',
    'shortDesc': 'Создана запросом к API',
    'desc': 'Полный текст статьи, созданной через API.',
}

# 1 список и одна статья — без токена
status, answer = call('GET', '/articles')
show('GET /api/articles (список)', status, answer, 200)
first_id = answer['data'][0]['id'] if status == 200 and answer['data'] else 1

status, answer = call('GET', f'/articles/{first_id}')
show(f'GET /api/articles/{first_id} (одна статья)', status, answer, 200)

# 2 регистрация и вход читателя
email = f'reader{random.randint(1000, 999999)}@test.ru'
status, answer = call('POST', '/signin', {'name': 'Читатель API', 'email': email, 'password': 'reader123'})
show('POST /api/signin (регистрация)', status, answer, 201)

status, answer = call('POST', '/login', {'email': email, 'password': 'reader123'})
show('POST /api/login (вход читателя)', status, answer, 200)
reader_token = answer.get('token') if isinstance(answer, dict) else None

# 3 без токена и читателю создавать статьи нельзя
status, answer = call('POST', '/articles', article)
show('POST /api/articles без токена', status, answer, 401)

status, answer = call('POST', '/articles', article, reader_token)
show('POST /api/articles читателем', status, answer, 403)

# 4 модератор: вход, создание, изменение, удаление статьи
status, answer = call('POST', '/login', {'email': MODERATOR_EMAIL, 'password': MODERATOR_PASSWORD})
show('POST /api/login (вход модератора)', status, answer, 200)
moderator_token = answer.get('token') if isinstance(answer, dict) else None

status, answer = call('POST', '/articles', article, moderator_token)
show('POST /api/articles модератором', status, answer, 201)
new_id = answer['article']['id'] if status == 201 else 0

article['name'] = 'Статья из API (изменена)'
status, answer = call('PUT', f'/articles/{new_id}', article, moderator_token)
show(f'PUT /api/articles/{new_id}', status, answer, 200)

status, answer = call('DELETE', f'/articles/{new_id}', None, moderator_token)
show(f'DELETE /api/articles/{new_id}', status, answer, 200)

# 5 выход: после него токен больше не работает
status, answer = call('POST', '/logout', None, reader_token)
show('POST /api/logout (выход читателя)', status, answer, 200)

status, answer = call('GET', '/user', None, reader_token)
show('GET /api/user со старым токеном', status, answer, 401)
