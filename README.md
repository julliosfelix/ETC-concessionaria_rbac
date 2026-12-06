# ETC - Concessionária RBAC

> Índice documental: [DOCUMENTATION-INDEX.md](DOCUMENTATION-INDEX.md)

Projeto didático desenvolvido para ensino de:

* Banco de Dados
* PHP com MVC
* PDO (acesso a dados)
* Autenticação (login)
* Autorização (RBAC)

---

## 🧠 Conceitos principais

### 🔐 Autenticação

Verifica **quem é o usuário**.

Exemplo:

* Email e senha válidos

---

### 🔑 Autorização

Verifica **o que o usuário pode fazer**.

Exemplo:

```php
Autorizacao::temPermissao('veiculo', 'ver_preco_oculto');
```

---

## 🧱 Estrutura do projeto

```
/app
  /controllers
  /models
  /views
  /core

/config
/public
/routes
```

---

## ⚙️ Tecnologias utilizadas

* PHP puro
* MySQL
* PDO
* XAMPP

---

## 🔐 Modelo de Permissão (RBAC)

Cada permissão é composta por:

* **recurso** → o que (ex: veiculo)
* **ação** → o que pode fazer (ex: ler, criar, aprovar)

Exemplo:

```
veiculo_ver_preco_oculto
```

No sistema:

```php
Autorizacao::temPermissao('veiculo', 'ver_preco_oculto');
```

---

## 🔄 Fluxo do sistema

1. Usuário faz login (autenticação)
2. Sistema carrega permissões do usuário
3. A cada ação:

   * verifica permissão
   * aplica regra de negócio
4. Executa ou bloqueia ação

---

## 💡 Exemplo prático

```php
if (!Autorizacao::temPermissao('veiculo', 'ver_preco_oculto')) {
    die("Acesso negado");
}
```

---

## 🧠 Regra importante

> Estar logado não significa ter permissão.

---

## 🚀 Objetivo do projeto

Servir como base para:

* ensino de segurança em sistemas
* compreensão de RBAC
* integração entre banco e aplicação

---

## 👨‍🏫 Uso em aula

Este projeto foi pensado para:

* facilitar o entendimento dos alunos
* mostrar práticas reais de mercado
* conectar teoria e prática

---

## 📌 Observações

* Porta MySQL: 3307 (XAMPP)
* Configurar corretamente no arquivo `database.php`

---

## ✍️ Autor

Jullios Felix

---
