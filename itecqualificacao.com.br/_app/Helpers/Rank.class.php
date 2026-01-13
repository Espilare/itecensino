<?php
/**
 * Rank [ MODEL ]
 * Modelo responsável por buscar dados dos simulados: nota individual e ranking de um simulado
 * @copyright (c) 2018, Rodolfo Richard 2SIGN WEB
 */

class Rank {
    private $Simulated;
    private $Proof;
    private $User;
    private $Type;

    /**
     * @param type $Simulated = Id da prova simulado (student_class_id)
     * @param type $User = Id do usuário
     */

    /**
     * <b>Retorna o Ranking:</b> Faz a busca pelas provas e retorna um ranking
     * @return ARRAY = $Rank = Array com ranking do simulado informado
     */
    private function setRanking($Simulated) {
        $this->Simulated = $Simulated;
        $Read = new Read;

        $Read->FullRead("SELECT "
            . "e.user_id, e.course_id, "
            . "u.user_name, u.user_lastname, u.user_thumb "
            . "FROM " . DB_SIMUL_ENROLLMENTS . " e "
            . "INNER JOIN " . DB_SIMUL . " c ON c.course_id = e.course_id "
            . "INNER JOIN " . DB_USERS . " u ON u.user_id = e.user_id "
            . "WHERE e.course_id = :cour "
            . "ORDER BY e.enrollment_access DESC, c.course_order ASC", "cour={$this->Simulated}"
        );
        if (!$Read->getResult()):
            return false;
        else:
            $RankCount = 0;
            foreach ($Read->getResult() as $Proff):
                $Rank[$RankCount] = array();
                $Media = 0;

                // OBTER A MELHOR NOTA DE CADA USUARIO
                $Notes = array();
                $Read->FullRead("SELECT cl.student_class_id FROM " . DB_SIMUL_CLASSES . " cl WHERE simulated_id = :cs AND user_id = :us AND student_class_play IS NOT NULL ORDER BY student_class_play ASC", "cs={$Proff['course_id']}&us={$Proff['user_id']}");
                if ($Read->getResult()):
                    foreach ($Read->getResult() as $StudentProf):
                        $Note = $this->getNote($StudentProf['student_class_id'], $Proff['user_id']); 
                        $Notes[] = isset($Note) ? $Note : '00';
                    endforeach;
                endif;
                
                if (!empty($Notes)):
                    arsort($Notes); 
                    $NotesASC = array();
                    foreach ($Notes as $N):
                        $NotesASC[] = $N;
                    endforeach;
                    $Note = $NotesASC[0];
                else:
                    $Note = '00';
                endif;

                $Rank[$RankCount]['user'] = $Proff['user_name'] . ' ' . $Proff['user_lastname'];
                $Rank[$RankCount]['user_id'] = $Proff['user_id'];
                $Rank[$RankCount]['user_thumb'] = $Proff['user_thumb'];
                $Rank[$RankCount]['proof_media'] = $Note;
                // $Rank[$RankCount]['proof_time'] = $Proff['student_class_time_left'];
                $Rank[$RankCount]['simulado'] = $Proff['course_id'];
                $RankCount++;
            endforeach;
            
            // Ordena os resultados
            if ( count($Rank) > 1 ):
                foreach ($Rank as $key => $row):
                    $Nota[$key]  = $row['proof_media'];
                endforeach;
                array_multisort($Nota, SORT_DESC, $Rank);
            endif;
            return $Rank;
        endif;
    }

    /**
     * <b>Retorna Nota do Aluno:</b> Faz a análise da prova e das questões, e retorna a nota do usuário
     * @return INT = $Simulated = ID do simulado
     * @return INT = $User = ID do usuario
     */
    private function setNote($Simulated, $User) {
        $this->Simulated = $Simulated;
        $Read = new Read;
        $Note = null;
        $Media = 0;

        $Read->FullRead("SELECT c.simulated_id, p.course_type, c.student_class_id FROM " . DB_SIMUL_CLASSES . " c INNER JOIN " . DB_USERS . " u ON u.user_id = c.user_id INNER JOIN " . DB_SIMUL . " p ON p.course_id = c.simulated_id WHERE c.student_class_id = :sim AND c.student_class_check = :st AND c.student_class_stop IS NOT NULL AND c.user_id = :us GROUP BY c.user_id ", "st=1&sim=" . $this->Simulated . "&us=" . $User);
        if (!$Read->getResult()):
            return null;
        else:
            $Simul = $Read->getResult()[0];
            $Read->ExeRead(DB_SIMUL_QUEST, "WHERE simulated_id = :id AND ques_title IS NOT NULL AND ques_desc IS NOT NULL ORDER BY ques_id ASC", "id={$Simul['simulated_id']}");
            if ($Read->getResult()):
                $GetAllQuestions = $Read->getRowCount();

                // VERIFICA MATRIZ DA PROVA
                if ($Simul['course_type'] == 1): // CÁLCULO DE MÉDIA PONDERADA COM PESO
                    // -- Não possui opção de "em branco" e a média de nota é calculada 
                    // -- de acordo com o peso de cada questão
                    $WeightAll = 0;
                    $Media = array();

                    foreach ($Read->getResult() as $Quest):
                        // Faz um loop em todas as opções da questão
                        $Read->ExeRead(DB_SIMUL_QUEST_OPT, "WHERE ques_id = :id ORDER BY opt_order ASC", "id={$Quest['ques_id']}");
                        if ($Read->getResult()):

                            // VERIFICA SE ALGUMA OPÇÃO FOI MARCADA COMO CORRETA
                            $Enable = false;
                            $Read->ExeRead(DB_SIMUL_QUEST_OPT, "WHERE ques_id = :id ORDER BY opt_order ASC", "id={$Quest['ques_id']}");
                            if ($Read->getResult()):
                                foreach ($Read->getResult() as $Option):
                                    if ($Option['opt_correct_answer'] == 1):
                                        $Enable = true;
                                    endif;
                                endforeach;
                            endif; 

                            $AllQuestions = $Read->getRowCount();
                            if ($Enable):
                                $ThisOption = $Read->getResult();

                                // Verifica qual opção o usuario selecionou para a questão
                                $Read->ExeRead(DB_SIMUL_PROOF, "WHERE student_class_id = :cl AND proof_question = :ques", "cl={$Simul['student_class_id']}&ques={$Quest['ques_id']}");
                                $UserOption = $Read->getResult() ? $Read->getResult()[0] : null;
                                
                                // Aplica o peso da questão
                                $WeightAll += $Quest['ques_weight'];

                                // Verifica se o usuario acertou a questão - se sim aplica o valor à soma
                                if (!empty($UserOption)):
                                    foreach ($ThisOption as $GetCorrect):
                                        if ($GetCorrect['opt_correct_answer'] && $UserOption['proof_option'] == $GetCorrect['opt_id']):
                                            
                                            if (empty($Media[$Quest['ques_weight']])):
                                                $Media[$Quest['ques_weight']] = 1;
                                            else:
                                                $Media[$Quest['ques_weight']] = ($Media[$Quest['ques_weight']] + 1);
                                            endif;
                                            
                                        endif;
                                    endforeach;
                                endif;
                            else:
                                $AllQuestions--;
                            endif;
                        endif;
                    endforeach;

                    $LastMedia = 00;
                    if (!empty($Media)):
                        foreach ($Media as $Key => $Value):
                            $LastMedia += ($Value * $Key);
                        endforeach;
                    endif;
                    return (int) round(($LastMedia * 100) / $WeightAll);
                
                elseif ($Simul['course_type'] == 2): // CÁLCULO DE MÉDIA COM OPÇÃO EM BRANCO
                    // -- Questões que são possíveis deixar "em branco" descontando
                    // -- as opções em branco da contagem geral da média
                    $WeightAll = 0;
                    $Media = 0;

                    foreach ($Read->getResult() as $Quest):
                        // Faz um loop em todas as opções da questão

                        $Read->ExeRead(DB_SIMUL_QUEST_OPT, "WHERE ques_id = :id ORDER BY opt_order ASC", "id={$Quest['ques_id']}");
                        if ($Read->getResult()):

                            // VERIFICA SE ALGUMA OPÇÃO FOI MARCADA COMO CORRETA
                            $Enable = false;
                            $Read->ExeRead(DB_SIMUL_QUEST_OPT, "WHERE ques_id = :id ORDER BY opt_order ASC", "id={$Quest['ques_id']}");
                            if ($Read->getResult()):
                                foreach ($Read->getResult() as $Option):
                                    if ($Option['opt_correct_answer'] == 1):
                                        $Enable = true;
                                    endif;
                                endforeach;
                            endif; 

                            if ($Enable):
                                $ThisOption = $Read->getResult();
                                
                                // Verifica qual opção o usuario selecionou para a questão
                                $Read->ExeRead(DB_SIMUL_PROOF, "WHERE student_class_id = :cl AND proof_question = :ques", "cl={$Simul['student_class_id']}&ques={$Quest['ques_id']}");
                                $UserOption = $Read->getResult() ? $Read->getResult()[0] : false;

                                // Verifica se o usuario acertou a questão - se sim aplica o valor à soma
                                if (!empty($UserOption)):
                                    foreach ($ThisOption as $GetCorrect):
                                        if ($GetCorrect['opt_correct_answer'] && $UserOption['proof_option'] == $GetCorrect['opt_id']):
                                            
                                            $Media++;
                                            // var_dump("correta ", $Media);
                                            
                                        elseif ($GetCorrect['opt_correct_answer'] && $UserOption['proof_option'] != $GetCorrect['opt_id']):
                                            
                                            $Media--;
                                            // var_dump("errada ", $Media);

                                        endif;
                                    endforeach;
                                else: 
                                    // var_dump("em branco");
                                    $GetAllQuestions--;
                                endif;
                            else:
                                $GetAllQuestions--;
                            endif;
                        endif;
                    endforeach;

                    // NOTA FINAL
                    return (int) $Media >= 1 ? round(($Media * 100) / $GetAllQuestions) : 0;
                else:
                    return null;
                endif;
            endif;
        endif;
    }  


    private function setNoteEAD($Proof, $User) {
        $this->Proof = $Proof;
        $Read = new Read;
        $Note = null;
        $Media = 0;

//BACKUP        $Read->FullRead("SELECT c.pr_id, p.pr_type, c.student_class_id FROM " . DB_SIMUL_CLASSES . " c INNER JOIN " . DB_USERS . " u ON u.user_id = c.user_id INNER JOIN " . DB_SIMUL_PROOFS . " p ON p.pr_id = c.pr_id WHERE c.student_class_id = :sim AND c.student_class_check = :st AND c.student_class_stop IS NOT NULL AND c.user_id = :us GROUP BY c.user_id ", "st=1&sim=" . $this->Proof . "&us=" . $User);
        $Read->FullRead("SELECT c.pr_id, p.pr_type, c.student_class_id, c.student_class_play, c.student_class_stop, c.student_class_check, p.pr_timer FROM " . DB_SIMUL_CLASSES . " c INNER JOIN " . DB_USERS . " u ON u.user_id = c.user_id INNER JOIN " . DB_SIMUL_PROOFS . " p ON p.pr_id = c.pr_id WHERE c.student_class_id = :sim AND c.student_class_pLay IS NOT NULL AND c.user_id = :us GROUP BY c.user_id ", "sim=" . $this->Proof . "&us=" . $User);
        if (!$Read->getResult()):
            return null;
        else:
            $Proof = $Read->getResult()[0];
            if(isset($Proof['student_class_play']) && !isset($Proof['student_class_stop'])){
                if(isset($Proof['pr_timer'])){
                $Horas = floor($Proof['pr_timer'] / 60);
                $Minutos = $Proof['pr_timer'] % 60;
                }else{
                    $Horas = 1;
                    $Minutos = 0;
                }
                $student_class_stop = date("Y-m-d H:i:s",strtotime("+ $Horas hours $Minutos minutes" ,strtotime($Proof['student_class_play'])));
                $ProofUpdate = [
                    "student_class_stop" => $student_class_stop,
                    "student_class_check" => true
                ];
                $Update = new Update();
                $Update->ExeUpdate(DB_SIMUL_CLASSES, $ProofUpdate, "WHERE student_class_id = :id", "id={$Proof['student_class_id']}");
            }
            $Read->ExeRead(DB_SIMUL_QUEST, "WHERE pr_id = :id AND ques_title IS NOT NULL AND ques_desc IS NOT NULL ORDER BY ques_id ASC", "id={$Proof['pr_id']}");

            if ($Read->getResult()):
                $GetAllQuestions = $Read->getRowCount();

                // VERIFICA MATRIZ DA PROVA
                if ($Proof['pr_type'] == 1): // CÁLCULO DE MÉDIA PONDERADA COM PESO
                    // -- Não possui opção de "em branco" e a média de nota é calculada 
                    // -- de acordo com o peso de cada questão
                    $WeightAll = 0;
                    $Media = array();

                    foreach ($Read->getResult() as $Quest):
                        // Faz um loop em todas as opções da questão
                        $Read->ExeRead(DB_SIMUL_QUEST_OPT, "WHERE ques_id = :id ORDER BY opt_order ASC", "id={$Quest['ques_id']}");
                        if ($Read->getResult()):

                            // VERIFICA SE ALGUMA OPÇÃO FOI MARCADA COMO CORRETA
                            $Enable = false;
                            $Read->ExeRead(DB_SIMUL_QUEST_OPT, "WHERE ques_id = :id ORDER BY opt_order ASC", "id={$Quest['ques_id']}");
                            if ($Read->getResult()):
                                foreach ($Read->getResult() as $Option):
                                    if ($Option['opt_correct_answer'] == 1):
                                        $Enable = true;
                                    endif;
                                endforeach;
                            endif; 

                            $AllQuestions = $Read->getRowCount();
                            if ($Enable):
                                $ThisOption = $Read->getResult();
                                
                                // Verifica qual opção o usuario selecionou para a questão
                                $Read->ExeRead(DB_SIMUL_PROOF, "WHERE student_class_id = :cl AND proof_question = :ques", "cl={$Proof['student_class_id']}&ques={$Quest['ques_id']}");
                                $UserOption = $Read->getResult() ? $Read->getResult()[0] : null;
                                
                                // Aplica o peso da questão
                                $WeightAll += $Quest['ques_weight'];

                                // Verifica se o usuario acertou a questão - se sim aplica o valor à soma
                                if (!empty($UserOption)):
                                    foreach ($ThisOption as $GetCorrect):
                                        if ($GetCorrect['opt_correct_answer'] && $UserOption['proof_option'] == $GetCorrect['opt_id']):
                                            
                                            if (empty($Media[$Quest['ques_weight']])):
                                                $Media[$Quest['ques_weight']] = 1;
                                            else:
                                                $Media[$Quest['ques_weight']] = ($Media[$Quest['ques_weight']] + 1);
                                            endif;
                                            
                                        endif;
                                    endforeach;
                                endif;
                            else:
                                $AllQuestions--;
                            endif;
                        endif;
                    endforeach;

                    $LastMedia = 00;
                    if (!empty($Media)):
                        foreach ($Media as $Key => $Value):
                            $LastMedia += ($Value * $Key);
                        endforeach;
                    endif;
                    return (int) round(($LastMedia * 100) / $WeightAll);
                
                elseif ($Proof['pr_type'] == 2): // CÁLCULO DE MÉDIA COM OPÇÃO EM BRANCO
                    // -- Questões que são possíveis deixar "em branco" descontando
                    // -- as opções em branco da contagem geral da média
                    $WeightAll = 0;
                    $Media = 0;

                    foreach ($Read->getResult() as $Quest):
                        // Faz um loop em todas as opções da questão

                        $Read->ExeRead(DB_SIMUL_QUEST_OPT, "WHERE ques_id = :id ORDER BY opt_order ASC", "id={$Quest['ques_id']}");
                        if ($Read->getResult()):

                            // VERIFICA SE ALGUMA OPÇÃO FOI MARCADA COMO CORRETA
                            $Enable = false;
                            $Read->ExeRead(DB_SIMUL_QUEST_OPT, "WHERE ques_id = :id ORDER BY opt_order ASC", "id={$Quest['ques_id']}");
                            if ($Read->getResult()):
                                foreach ($Read->getResult() as $Option):
                                    if ($Option['opt_correct_answer'] == 1):
                                        $Enable = true;
                                    endif;
                                endforeach;
                            endif; 

                            if ($Enable):
                                $ThisOption = $Read->getResult();
                                
                                // Verifica qual opção o usuario selecionou para a questão
                                $Read->ExeRead(DB_SIMUL_PROOF, "WHERE student_class_id = :cl AND proof_question = :ques", "cl={$Proof['student_class_id']}&ques={$Quest['ques_id']}");
                                $UserOption = $Read->getResult() ? $Read->getResult()[0] : false;

                                // Verifica se o usuario acertou a questão - se sim aplica o valor à soma
                                if (!empty($UserOption)):
                                    foreach ($ThisOption as $GetCorrect):
                                        if ($GetCorrect['opt_correct_answer'] && $UserOption['proof_option'] == $GetCorrect['opt_id']):
                                            
                                            $Media++;
                                            // var_dump("correta ", $Media);
                                            
                                        elseif ($GetCorrect['opt_correct_answer'] && $UserOption['proof_option'] != $GetCorrect['opt_id']):
                                            
                                            $Media--;
                                            // var_dump("errada ", $Media);

                                        endif;
                                    endforeach;
                                else: 
                                    // var_dump("em branco");
                                    $GetAllQuestions--;
                                endif;
                            else: 
                                $GetAllQuestions--;
                            endif;
                        endif;
                    endforeach;

                    // NOTA FINAL
                    return (int) $Media >= 1 ? round(($Media * 100) / $GetAllQuestions) : 0;
                else:
                    return null;
                endif;
            endif;
        endif;
    }

    /**
     * <b>Retorna MELHOR Nota do Aluno:</b> Faz uma análise de todas as tentativas de uma prova e retorna a melhor nota do usuário
     * @return INT = $Note = Nota que o usuario tirou na prova
     */
    private function setBestNote($Proof, $User) {
        $Read = new Read;
        $Note = null;
        $Media = 0;

        $Read->FullRead("SELECT sim.*, cl.student_class_play, cl.student_class_check, cl.student_class_id FROM " . DB_SIMUL_CLASSES . " cl INNER JOIN " . DB_SIMUL . " sim ON sim.course_id = :cs WHERE cl.simulated_id = :cs AND user_id = :us AND student_class_play IS NOT NULL ORDER BY student_class_play ASC", "cs={$Proof}&us={$User}");
        if (!$Read->getResult()):
            return null;
        else:
            $Medias = array();
            foreach ($Read->getResult() as $Simul):
                extract($Simul);

                if (empty($simulated_timer)):
                    $ModuleUnlocked = true;
                else:
                    $Horas = floor($simulated_timer / 60);
                    $Minutos = $simulated_timer % 60;
                    $MaxPlayDate = date("Y-m-d H:i:s", strtotime("+ $Horas hours $Minutos minutes", strtotime($student_class_play)));
                    $ReleaseUnlock = strtotime($MaxPlayDate);
                    $ModuleUnlocked = ($ReleaseUnlock <= time() ? true : ($student_class_check ? true : false));
                    $ModuleUnlockDate = date("d/m/Y \à\s H\hi", strtotime($MaxPlayDate));
                endif;

                if (!$ModuleUnlocked):
                    // A PROVA AINDA ESTÁ EM ABERTO
                else:
                    $Medias[] = $this->getNote($student_class_id, $User);
                endif;
            endforeach;

            if (count($Medias) >= 1):
                arsort($Medias);
                foreach ($Medias as $N):
                    $MediasASC[] = $N;
                endforeach;
                $Medias = $MediasASC[0];
            endif;
        endif;

        return $Medias;
    }

    private function setBestNoteEAD($Proof, $User) {
        $Read = new Read;
        $Note = null;
        $Media = 0;

        $Read->FullRead("SELECT pro.*, cl.student_class_play, cl.student_class_check, cl.student_class_id FROM " . DB_SIMUL_CLASSES . " cl INNER JOIN " . DB_SIMUL_PROOFS . " pro ON pro.pr_id = :cs WHERE cl.pr_id = :cs AND user_id = :us AND student_class_play IS NOT NULL ORDER BY student_class_play ASC", "cs={$Proof}&us={$User}");
        if (!$Read->getResult()):
            return null;
        else:
            $Medias = array();
            foreach ($Read->getResult() as $Proof):
                extract($Proof);

                if ($pr_timer_type == 1):
                    $Horas = floor($pr_timer / 60);
                    $Minutos = $pr_timer % 60;
                    $ProofTime = ($Horas != 1 ? ($Horas > 1 ? '<b>' . $Horas . "</b> horas e" : ''): '<b>' . $Horas . "</b> hora e") . ' <b>' . $Minutos . ($Minutos != 1 ? '</b> minutos':'</b> minuto');
            
                    $MaxPlayDate = date("Y-m-d H:i:s", strtotime("+ $Horas hours $Minutos minutes", strtotime($student_class_play)));
                    $ReleaseUnlock = strtotime($MaxPlayDate);
                    $ModuleUnlocked = ($ReleaseUnlock <= time() ? true : ($student_class_check ? true : false));
                else:
                    $dateOut = strtotime($pr_timer_dateout);
                    $dateNow = strtotime(date('Y-m-d H:i:s'));
                    $ModuleUnlocked = true;
            
                    if ($dateNow < $dateOut):
                        $ModuleUnlocked = false;
                    endif;
                endif;

                if (!$ModuleUnlocked):
                    // A PROVA AINDA ESTÁ EM ABERTO
                else:
                    $Medias[] = $this->getNote($student_class_id, $User, 'proof');
                endif;
            endforeach;

            if (count($Medias) >= 1):
                arsort($Medias);
                foreach ($Medias as $N):
                    $MediasASC[] = $N;
                endforeach;
                $Medias = $MediasASC[0];
            endif;
        endif;

        return $Medias;
    }

    
    
    public function getRanking($Simulated) {
        $Rank = $this->setRanking($Simulated);
        return $Rank;
	}

	public function getNote($Simulated, $User, $Type = null) {
        if (isset($Type)):
            $Note = $this->setNoteEAD($Simulated, $User);
        else:
            $Note = $this->setNote($Simulated, $User);
        endif;
        return $Note;
    }
    
    public function getBestNote($Proof, $User, $Type = null) {
        if (isset($Type)):
            $Note = $this->setBestNoteEAD($Proof, $User);
        else:
            $Note = $this->setBestNote($Proof, $User);
        endif;
        return $Note;
	}
}