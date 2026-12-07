<?php
function request_color($status){return ['Em análise'=>'analysis','Pendente'=>'analysis','Em andamento'=>'progress','Negado'=>'denied','Concluído'=>'done'][$status]??'analysis';}
function request_label($status){return $status==='Pendente'?'Em análise':$status;}
function request_event($id,$status,$answer,$actor,$kind){q('INSERT INTO request_history(request_id,status,answer,actor_id,event_kind,occurred_at) VALUES (?,?,?,?,?,?)',[$id,$status,$answer,$actor,$kind,date('Y-m-d H:i:s')]);}
function request_history_render($x){
 $events=q('SELECT h.*,u.name FROM request_history h LEFT JOIN users u ON u.id=h.actor_id WHERE h.request_id=? ORDER BY h.id DESC',[$x['id']])->fetchAll(PDO::FETCH_ASSOC);
 echo '<h4>Histórico de movimentações</h4>';
 if(!$events || !in_array('opened',array_column($events,'event_kind'),true)) echo '<p class="muted">Solicitação anterior à atualização: data de abertura não registrada.</p>';
 foreach($events as $e){$label=$e['event_kind']==='opened'?'Solicitação aberta':request_label($e['status']);echo '<div class="request-event req-'.request_color($e['status']).'"><strong>'.h($label).'</strong><small>'.h($e['event_kind']==='legacy'?'Data e horário não registrados':date('d/m/Y H:i:s',strtotime($e['occurred_at']))).' · '.h($e['name']??'Usuário indisponível').'</small><div class="request-text">'.h($e['answer']?:'Sem resposta textual.').'</div></div>';}
 if(!$events && !empty($x['answer'])) echo '<div class="request-event req-'.request_color($x['status']).'"><strong>Resposta anterior</strong><small>Data e horário não registrados</small><div class="request-text">'.h($x['answer']).'</div></div>';
}
