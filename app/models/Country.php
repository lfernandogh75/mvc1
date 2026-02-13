<?php
class Country
{
    private $pdo;
    public function __construct($pdo)
    {
        $this->pdo=$pdo;
    }
    public function all()
    {
        $sql ="SELECT * FROM country";
        return $this->pdo
                    ->query($sql)
                    ->fetchAll(PDO::FETCH_ASSOC);
    }
    public function create($name)
    {
        $sql = "INSERT INTO country (name) VALUES (:name)";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute(['name'=>$name]);
    }

    public function delete($id)
    {
        $sql= "DELETE FROM country WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute(['id'=> $id]);
    }
}