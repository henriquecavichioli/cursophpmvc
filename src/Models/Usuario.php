<?php
namespace App\Models;

use Core\Model;

class Usuario extends Model
{
    public function all()
    {
        return $this->db->query("SELECT * FROM usuarios ORDER BY id DESC")->fetch_all(MYSQLI_ASSOC);
    }

    public function find($id)
    {
        $stmt = $this->db->prepare("SELECT * FROM usuarios WHERE id = ?");
        $stmt->bind_param('i', $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function create($dados)
    {
        $sql = "INSERT INTO usuarios (nome, email, telefone, data_nascimento, ativo, senha, criado_em)
                VALUES (?, ?, ?, ?, ?, ?, NOW())";
        $stmt = $this->db->prepare($sql);

        $senha = password_hash($dados['senha'], PASSWORD_DEFAULT);
        $ativo = isset($dados['ativo']) ? 1 : 0;

        $stmt->bind_param(
            'ssssis',
            $dados['nome'],
            $dados['email'],
            $dados['telefone'],
            $dados['data_nascimento'],
            $ativo,
            $senha
        );

        return $stmt->execute();
    }

    public function update($dados)
    {
        $ativo = isset($dados['ativo']) ? 1 : 0;

        if (!empty($dados['senha'])) {
            $sql = "UPDATE usuarios SET nome=?, email=?, telefone=?, data_nascimento=?, ativo=?, senha=? WHERE id=?";
            $stmt = $this->db->prepare($sql);
            $senha = password_hash($dados['senha'], PASSWORD_DEFAULT);
            $stmt->bind_param(
                'ssssisi',
                $dados['nome'],
                $dados['email'],
                $dados['telefone'],
                $dados['data_nascimento'],
                $ativo,
                $senha,
                $dados['id']
            );
        } else {
            $sql = "UPDATE usuarios SET nome=?, email=?, telefone=?, data_nascimento=?, ativo=? WHERE id=?";
            $stmt = $this->db->prepare($sql);
            $stmt->bind_param(
                'ssssii',
                $dados['nome'],
                $dados['email'],
                $dados['telefone'],
                $dados['data_nascimento'],
                $ativo,
                $dados['id']
            );
        }

        return $stmt->execute();
    }

    public function delete($id)
    {
        $stmt = $this->db->prepare("DELETE FROM usuarios WHERE id=?");
        $stmt->bind_param('i', $id);
        return $stmt->execute();
    }
}
