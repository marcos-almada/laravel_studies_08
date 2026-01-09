# 🛡️ Estudo de Autenticação com Laravel Fortify

O foco foi implementar a autenticação utilizando o **Laravel Fortify**, que fornece a implementação de backend para autenticação sem depender de uma interface de usuário pré-definida.

## 🚀 O que foi abordado

Este projeto foi essencial para entender como a autenticação funciona "por baixo do capô", cobrindo:

- **Instalação do Fortify:** Configuração do pacote em um projeto limpo.
- **Criação Manual de Views:** Desenvolvimento das telas de Login, Registro e Layouts (já que o Fortify não traz frontend).
- **Lógica de Autenticação:**
  - Login e Logout.
  - Registro de novos usuários com validação de dados.
  - Exibição de dados do usuário autenticado.
- **Recuperação de Senha:** Implementação completa do fluxo de "Esqueci minha senha" (Link por e-mail e Redefinição).
- **Segurança e Erros:** Tratamento de mensagens de erro e validações de segurança.

## 🛠️ Tecnologias Utilizadas

- **PHP 8.x**
- **Laravel 11**
- **Laravel Fortify** (Backend de Autenticação Headless)
- **Blade** (Para construção das Views)
- **CSS Personalizado/Bootstrap** (Estilização das telas)
- **MySQL**

