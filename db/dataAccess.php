<?php

class dataAccess{
    private $connection;
    
    private function connect(){
        try{
            $db = "plataformaticket";
            $user = "root";
            $pwd = "";
            $server = "localhost";
    
            $this->connection = mysqli_connect($server, $user, $pwd, $db);
            if(!$this->connection) 
                //die ("error");
            die("Erro na conexão: " . mysqli_connect_error());
        }catch(Exception $ex){
            throw $ex;
        }
        
    }

    private function execute($q){
        try{
            $res = mysqli_query($this->connection, $q);
            if(!$res)
                die("invalid query");
            else
                return $res;
        }catch(Exception $ex){
            throw $ex;
        }
    }
    
    private function disconnect(){
        mysqli_close($this->connection);
    }

    private function executeSQL($query){
        try{
            $this->connect();
            $res = $this->execute($query);
            $this->disconnect();
            return $res;
        }catch(Exception $e){
            throw $e;
        }        
    }    

    public function signup($nome, $email, $password, $codigo, $dataNascimento){
        try {
            $qry = "SELECT * FROM utilizadores WHERE email = '$email' AND ativo = 1";
            $res = $this->executeSQL($qry);
    
            if (mysqli_num_rows($res) >= 1) {
                return 0;
            } else {
                // Obter idTipoUtilizador com base no código de registo
                $qryCodigo = "SELECT idTipoUtilizador FROM codigoRegistos WHERE codigo = '$codigo'";
                $resCodigo = $this->executeSQL($qryCodigo);
    
                if (mysqli_num_rows($resCodigo) == 1) {
                    $row = mysqli_fetch_assoc($resCodigo);
                    $idTipo = $row['idTipoUtilizador'];
    
                
                    $qry = "INSERT INTO utilizadores (nome, email, password, idTipoUtilizador, dataNascimento)
                            VALUES ('$nome', '$email', '$password', $idTipo, '$dataNascimento')";
                    $this->executeSQL($qry);
                    return 1;
                } else {
                    return -2;
                }
            }
        } catch (Exception $ex) {
            //die("Erro durante o registo: " . $ex->getMessage());
            return -1;
        }
    }

    public function signin($email, $password){
        try{
            $encriptada = md5($password);
            $query = "select id, nome, idTipoUtilizador, YEAR(dataNascimento) AS anoNascimento 
            from utilizadores where 
            email = '$email' and password = '$encriptada' and ativo = 1";
            $res = $this->executeSQL($query);
            return $res;
        }catch(Exception $ex){
            //die("Erro durante o registo: " . $ex->getMessage());
            return -1;
        }   
    }

    public function getUsers(){
        try{
            $query = " SELECT u.id, u.nome, u.email, t.nome as tipo from utilizadores u inner join 
            tiposutilizadores t on u.idTipoUtilizador = t.id where u.ativo = 1 order by u.id";
            $res = $this->executeSQL($query);
            return $res;
        }catch(Exception $ex){
            //die("Erro durante o registo: " . $ex->getMessage());
            return -1;
        }
    }

    public function getUser($id){
        try{
            $query = "SELECT u.id, u.nome, u.email, u.idTipoUtilizador, t.nome as tipo 
                        FROM utilizadores u 
                        INNER JOIN tiposutilizadores t ON u.idTipoUtilizador = t.id 
                        WHERE u.id = $id";
            $res = $this->executeSQL($query);
            return $res;
        }catch(Exception $ex){
            //die("Erro durante o registo: " . $ex->getMessage());
            return -1;
        }
    }

    public function getTicket($id){
        try{
            $query = "SELECT 
                    T.id AS idTicket,
                    T.descricao,
                    ET.nome AS estado,
                    UR.nome AS responsavel
                FROM 
                    Tickets T
                JOIN 
                    EstadosTickets ET ON T.idEstadoTicket = ET.id
                JOIN 
                    Utilizadores UR ON T.idUtilizadorResponsavel = UR.id
                WHERE 
                    T.id = $id;
                ";
            $res = $this->executeSQL($query);
            return $res;
        } catch(Exception $ex){
            return -1;
        }
    }

    public function getAllTickets() {
        try {
              $query = "SELECT
                    T.id,
                    TT.nome AS tipo,
                    ET.nome AS estado,
                    U1.nome AS criador,
                    U2.nome AS responsavel,
                    T.datahora,
                    T.descricao,
                    T.idEstadoTicket,
                    T.dataReserva
                FROM Tickets T
                INNER JOIN TiposTickets TT ON T.idTipoTicket = TT.id
                INNER JOIN EstadosTickets ET ON T.idEstadoTicket = ET.id
                INNER JOIN Utilizadores U1 ON T.idUtilizador = U1.id
                INNER JOIN Utilizadores U2 ON T.idUtilizadorResponsavel = U2.id
                WHERE T.ativo = 1";
            $res = $this->executeSQL($query);
            return $res;
        } catch (Exception $ex) {
            //die("Erro: ". $ex->getMessage());
            return -1;
        }
    }

    public function getMyTickets($id){
        try{
            $query = "SELECT
                    T.id,
                    TT.nome AS tipo,
                    ET.nome AS estado,
                    U1.nome AS criador,
                    U2.nome AS responsavel,
                    T.datahora,
                    T.descricao,
                    T.idEstadoTicket,
                    T.dataReserva
                FROM Tickets T
                INNER JOIN TiposTickets TT ON T.idTipoTicket = TT.id
                INNER JOIN EstadosTickets ET ON T.idEstadoTicket = ET.id
                INNER JOIN Utilizadores U1 ON T.idUtilizador = U1.id
                INNER JOIN Utilizadores U2 ON T.idUtilizadorResponsavel = U2.id
                WHERE T.idUtilizadorResponsavel = $id AND T.ativo = 1;
                ";
            $res = $this->executeSQL($query);
            return $res;
        } catch (Exception $ex){
            //die("Erro: ". $ex->getMessage());
            return -1;
        }
    }

    public function getMyCreatedTickets($id){
        try{
            $query = "SELECT 
                T.descricao, 
                T.datahora, 
                tiposTickets.nome,
                ET.nome AS estado
            FROM 
                Tickets T
            INNER JOIN 
                EstadosTickets ET ON T.idEstadoTicket = ET.id
            INNER JOIN
                tiposTickets ON T.idTipoTicket = tiposTickets.id
            WHERE 
                T.idUtilizador = $id AND T.ativo = 1";
            $res = $this->executeSQL($query);
            return $res;
        }catch (Exception $ex){
            //die("Erro: ". $ex->getMessage());
            return -1;
        }
    }

    public function getUsersResponsable($id){
        try{
            $qry = "SELECT idUtilizadorResponsavel FROM tickets where id = $id";
            $res1 = $this->executeSQL($qry);
            $res2 = mysqli_fetch_object($res1);
            $idResponsavel = $res2->idUtilizadorResponsavel;


            $query = "SELECT * FROM utilizadores WHERE idTipoUtilizador = 2 OR idTipoUtilizador = 3";
            $res = $this->executeSQL($query);
            return ['responsaveis' => $res, 'responsavelAtual'=> $idResponsavel];
        }catch(Exception $ex){
            //die("Erro durante o registo: " . $ex->getMessage());
            return -1;
        }
    }

    public function getContratos() {
        try {
             $query = "SELECT
            C.id,
            C.dataCriacao,
            C.dataInicio,
            C.dataFim,
            EC.nome AS estadocontrato,
            U.nome AS utilizador,
            YEAR(U.dataNascimento) AS anoNascimento,
            TC.nome AS tipocontrato,
            TC.mensalidade AS ValorMensalidade
          FROM Contratos C
          LEFT JOIN EstadosContratos EC ON C.idEstadoContrato = EC.id
          LEFT JOIN Utilizadores U ON C.idUtilizador = U.id
          LEFT JOIN TiposContratos TC ON C.idTipoContrato = TC.id
          WHERE C.ativo = 1";
            $res = $this->executeSQL($query);
            return $res;
        } catch (Exception $ex) {
            //die("Erro ". $ex->getMessage());
            return -1;
        }
    }

    public function getContrato($id){
        try{
            $query = "SELECT contratos.id,
                tiposcontratos.nome AS tipo_contrato,
                contratos.dataFim,
                estadoscontratos.nome AS estado_contrato,
                YEAR(utilizadores.dataNascimento) AS ano_nascimento
            FROM 
                contratos
            INNER JOIN TiposContratos ON contratos.idTipoContrato = TiposContratos.id
            INNER JOIN EstadosContratos ON contratos.idEstadoContrato = EstadosContratos.id
            INNER JOIN Utilizadores ON contratos.idUtilizador = Utilizadores.id
            WHERE 
                contratos.id = $id";
            $res = $this->executeSQL($query);
            return $res;
        } catch (Exception $ex){
            //die("Erro ". $ex->getMessage());
            return -1;
        }
    }

     public function getcodigoRegistos() {
        try {
               $query = "SELECT codigoregistos.id,codigoregistos.codigo, Tiposutilizadores.nome
                    FROM codigoregistos
                    JOIN TiposUtilizadores ON codigoregistos.idTipoUtilizador = Tiposutilizadores.id";
                   
            $res = $this->executeSQL($query);
            return $res;
        } catch (Exception $ex) {
            //die("Erro: ". $ex->getMessage());
            return -1;
        }
    }

    public function getPagamentos() {
        try {
            $query = "SELECT
                        P.id,
                        ROUND(
                            CASE
                                WHEN (YEAR(CURDATE()) - YEAR(U.dataNascimento)) <= 30 THEN TC.Mensalidade * 0.5
                                ELSE TC.Mensalidade
                            END,
                            2
                        ) AS mensalidade,
                        P.datahora,
                        P.mes,
                        P.estado,
                        U.nome AS utilizador,
                        TC.nome AS tipoContrato,
                        P.comprovativo_pdf
                    FROM Pagamentos P
                    INNER JOIN Utilizadores U ON P.idUtilizador = U.id
                    INNER JOIN TiposContratos TC ON P.idTipoContrato = TC.id
                    WHERE U.ativo = 1;
                    ";
            return $this->executeSQL($query);
        } catch (Exception $ex) {
            //die("Erro: ". $ex->getMessage());
            return -1;
        }
    }

    public function getCodigoRegisto($id){
        try{
            $query = "SELECT id,codigo from codigoregistos where id=$id";
            $res = $this->executeSQL($query);
            return $res;
        }catch (Exception $ex){
            //die("Erro: ". $ex->getMessage());
            return -1;
        }
    }

    public function getTiposUtilizadores(){
        try{
            $query = "SELECT id,nome FROM TiposUtilizadores";
            $this->executeSQL($query);
            return 1;
        }catch(Exception $ex){
            return -1;
        }  
    }

    public function getTipoContratos(){
        try{
            $query = "SELECT id, nome, mensalidade FROM tiposcontratos";
            $res = $this->executeSQL($query);
            return $res;
        } catch(Exception $ex){
            //die("Erro: ". $ex->getMessage());
            return -1;
        }
    }

    public function getEmpreendedores(){
        try{
            $query = "SELECT id , nome FROM utilizadores where idTipoUtilizador = 1";
            $res = $this->executeSQL($query);
            return $res;
        }catch(Exception $ex){
            //die("Erro: ". $ex->getMessage());
            return -1;
        }
    }

    public function getHorasReseva($id){
        try{
            $query = "SELECT horaReservasAuditorio, horaReservasSalaReunioes FROM utilizadores WHERE id=$id";
            $res = $this->executeSQL($query);
            return $res;
        }catch(Exception $ex){
            //die("Erro: ". $ex->getMessage());
            return -1;
        }
    }

    public function getHorasDiponivel(){
        try{
            $query = "SELECT nome,horaReservasAuditorio, horaReservasSalaReunioes FROM utilizadores WHERE ativo = 1";
            $res = $this->executeSQL($query);
            return $res;
        }catch(Exception $ex){
            //die("Erro: ". $ex->getMessage());
            return -1;
        }
    }

    public function getTotalTickets(){
        try{
            
            $query = "SELECT COUNT(*) AS total_tickets FROM tickets where ativo = 1";
            $result = $this->executeSQL($query);

            if ($result && $result->num_rows > 0) {
                $row = $result->fetch_assoc(); // pega o primeiro resultado
                return (int)$row['total_tickets'];
            }
            return 0; // se não houver resultados

        }catch(Exception $ex){
            return -1;
        }
    }

    public function getTicketsPorTipo() {
        try {
            $query = "SELECT
                        TT.nome AS tipo,
                        COUNT(*) AS total
                    FROM Tickets T
                    INNER JOIN TiposTickets TT ON T.idTipoTicket = TT.id
                    WHERE T.ativo = 1
                    GROUP BY TT.nome
                    ORDER BY total DESC";
            $res = $this->executeSQL($query);
            return $res;
        } catch (Exception $ex) {
            //die("Erro: ". $ex->getMessage());
            return -1;
        }
    }

    public function getTicketsPorEstado(){
        try{
            $query = "SELECT E.nome AS estado, COUNT(T.id) AS total
                    FROM EstadosTickets E
                    LEFT JOIN Tickets T ON E.id = T.idEstadoTicket
                    WHERE T.ativo = 1
                    GROUP BY E.id, E.nome
                    ORDER BY E.id";
            $result = $this->executeSQL($query);
            return $result;
        }catch(Exception $ex){
            //die("Erro: ". $ex->getMessage());
            return -1;
        }
    }

    public function getQuantidadeTicketsPorEstado(){
        try{
            $query = "SELECT EstadosTickets.nome, COUNT(*) AS total 
                    FROM Tickets 
                    JOIN EstadosTickets ON Tickets.idEstadoTicket = EstadosTickets.id 
                    WHERE Tickets.ativo = 1
                    GROUP BY EstadosTickets.nome";
            $result = $this->executeSQL($query);
            return $result;
        }catch(Exception $ex){
            //die("Erro: ". $ex->getMessage());
            return -1;
        }
    }
 
    public function getTotalReservas(){
        try{
            $query="SELECT u.nome, COUNT(*) AS total
            FROM Tickets t
            JOIN Utilizadores u ON t.idUtilizador = u.id
            WHERE t.ativo = 1
            GROUP BY u.nome
            ORDER BY total DESC
            LIMIT 1";
            $result = $this->executeSQL($query);
            return $result;
        }catch(Exception $ex){
            //die("Erro: ". $ex->getMessage());
            return -1;
        }
    }

    public function getHorasAuditorio(){
        try{
            $query = "SELECT horaReservasAuditorio FROM utilizadores";
            $result = $this->executeSQL($query);

            $horasAuditorio = [];

            if($result->num_rows > 0){
                while($row = $result->fetch_assoc()){
                    $horasAuditorio[] = (int) $row['horaReservasAuditorio'];
                }
            }
            return $horasAuditorio;
        }catch(Exception $ex){
            return -1;
        }
    }

    public function getHorasSalaReunios(){
        try{
            $query = "SELECT horaReservasSalaReunioes FROM utilizadores";
            $result = $this->executeSQL($query);

            $horasSalaReunioes = [];

            if($result->num_rows > 0){
                while($row = $result->fetch_assoc()){
                    $horasSalaReunioes[] = (int) $row['horaReservasSalaReunioes'];
                }
            }
            return $horasSalaReunioes = [];
        }catch(Exception $ex){
            return -1;
        }
    }

    public function delete($id){
        try{
            //$query = "update utilizadores set  idTipoUtilizador=$tipo where id = $id";
            $q1 = "update tickets set ativo = 0 where idUtilizador = $id";
            $this->executeSQL($q1);
            /*
            $q = "update pagamentos set ativo = 0 where idUtilizador = $id";
            $this->executeSQL($q);
            */
            $qr = "update contratos set ativo = 0 where idUtilizador = $id";
            $this->executeSQL($qr);

            $query = "update utilizadores set ativo = 0 where id = $id";
            $this->executeSQL($query);
            return 1;

        } catch(Exception $ex){
            //die("Erro durante o registo: " . $ex->getMessage());
            return -1;
        }
    }

    public function deleteTicket($id){
        try{
            $query = "update tickets set ativo = 0 where id= $id";
            $this->executeSQL($query);
            return 1;
        } catch(Exception $ex){
            //die("Erro ". $ex->getMessage());
            return -1;
        }
    }
     public function deleteContrato($id){
        try{
            $query = "update contratos set ativo = 0 where id= $id";
            $this->executeSQL($query);
            return 1;
        } catch(Exception $ex){
            //die("Erro ". $ex->getMessage());
            return -1;
        }
    }

    public function deletePagamento($id){
        try{
            $query = "update pagamentos set ativo = 0 where id= $id";
            $this->executeSQL($query);
            return 1;
        } catch(Exception $ex){
            //die("Erro ". $ex->getMessage());
            return -1;
        }
    }

    public function edit($id, $tipo){
        try{
            $query = "update utilizadores set  idTipoUtilizador=$tipo where id = $id";
            $this->executeSQL($query);  
            return 1;
        } catch (Exception $ex){
            //die("Erro durante o registo: " . $ex->getMessage());
            return -1;
        }
    }

    public function editEstadoPagamento($id, $estado){
        try{
            $query = "UPDATE pagamentos SET
            estado = '$estado' WHERE id = $id";
            $this->executeSQL($query);
            return 1;
        }catch(Exception $ex){
            //die("Erro durante o registo: " . $ex->getMessage());
            return -1;
        }
    }

    public function editTicket($id, $estado, $responsavel){
        try{
            $query = "UPDATE tickets SET
                        idEstadoTicket = '$estado',
                        idUtilizadorResponsavel = '$responsavel'
                    WHERE id = $id";
            $this->executeSQL($query);
            return 1;
        } catch (Exception $ex) {
            //die("Erro ". $ex->getMessage());
            return -1;
        }
    }

    public function editMyTicket($id, $estado){
        try{
            $query = "UPDATE tickets SET
                        idEstadoTicket = '$estado'
                    WHERE id = $id";
            $this->executeSQL($query);
            return 1;
        } catch (Exception $ex) {
            //die("Erro ". $ex->getMessage());
            return -1;
        }
    }

    public function editContrato($id, $estado, $dataFim, $tipoContrato){
    try {
        $query = "UPDATE contratos SET 
            idEstadoContrato = '$estado', 
            dataFim = '$dataFim', 
            idTipoContrato = '$tipoContrato' 
            WHERE id = $id";
        
        $this->executeSQL($query);
        return 1;
    } catch (Exception $ex) {
        //die("Erro " . $ex->getMessage());
        return -1;
    }
}

    public function editcodigoRegisto($id, $codigo) {
        try {
            $query = "UPDATE codigoRegistos SET codigo = '$codigo' where id = $id";
            $this->executeSQL($query);
            return 1;
        } catch (Exception $ex) {
            //die("Erro: ". $ex->getMessage());
            return -1;
        }
    }

    public function createTicket($idTipoTicket, $idEstadoTicket, $idUtilizador,$descricao, $dataReserva){
        try{
            $sqlResponsavel = "SELECT id FROM utilizadores WHERE idTipoUtilizador = 3";
            $result = $this->executeSQL($sqlResponsavel);
            if ($result->num_rows > 0){
                $row = $result->fetch_assoc();
                $idUtilizadorResponsavel = $row['id'];
            }

            $query = "INSERT INTO tickets (idTipoTicket, idEstadoTicket, idUtilizador, idUtilizadorResponsavel, descricao, dataReserva) 
            VALUES ($idTipoTicket,$idEstadoTicket,$idUtilizador,$idUtilizadorResponsavel,'$descricao', '$dataReserva')";
            $this->executeSQL($query);
            return 1;
        } catch (Exception $ex){
            //die("Erro: ". $ex->getMessage());
            return -1;
        }
    }

    public function createContrato($dataInicio, $dataFim, $utilizador, $tipoContrato){
        try{
            $query="INSERT INTO contratos(dataCriacao,dataInicio,dataFim,idEstadoContrato,idUtilizador,idTipoContrato) 
            VALUES (NOW(), '$dataInicio', '$dataFim', 1, $utilizador, $tipoContrato)";
            $this->executeSQL($query);
            return 1;
        }catch(Exception $ex){
            //die("Erro: ". $ex->getMessage());
            return -1;
        }
    }

    public function createPagamento($idUtilizador,$mes,$tipoContrato,$comprovativo){
        try{
            $query="INSERT INTO pagamentos(idUtilizador, datahora, mes, idTipoContrato, comprovativo_pdf)
                  VALUES ($idUtilizador, NOW() , '$mes', '$tipoContrato','$comprovativo')";
            $this->executeSQL($query);
            return 1;
        }catch(Exception $ex){
            //die("Erro: ". $ex->getMessage());
            return -1;
        }
    }

    public function reserva($id, $tempo, $local){
        try{
            if ($local == "1"){
                if($tempo <= 8){
                    $query = "UPDATE utilizadores
                    SET horaReservasAuditorio = horaReservasAuditorio - $tempo
                    WHERE id=$id";
                } else {
                    return -2;   
                }
            } else {
                if ($tempo <= 8){
                    $query = "UPDATE utilizadores
                    SET horaReservasSalaReunioes = horaReservasSalaReunioes - $tempo
                    WHERE id=$id";
                } else {
                    return -2;
                }
            }
            $this->executeSQL($query);
            return 1;
        } catch (Exception $ex){
            //die("Erro: ". $ex->getMessage());
            return -1;
        }
    }

    public function reset(){
        try{
            $query = "SELECT MONTH(ultimo_reset) AS mes_reset FROM resets LIMIT 1";
            $result = $this->executeSQL($query);

            if ($result && $result->num_rows > 0) {
                $row = $result->fetch_assoc();
                $mesUltimoReset = (int)$row['mes_reset'];
                $mesAtual = (int)date('n'); // Mês atual (1-12)

                if ($mesUltimoReset !== $mesAtual) {
                    // Reset desejado
                    $this->executeSQL("UPDATE utilizadores SET horaReservasAuditorio = 8, horaReservasSalaReunioes = 8");
                    // Atualiza a data do último reset
                    $this->executeSQL("UPDATE resets SET ultimo_reset = CURDATE()");
                }
            }
        }catch(Exception $ex){
            //die("Erro: ". $ex->getMessage());
            return -1;
        }

    }
}
?>