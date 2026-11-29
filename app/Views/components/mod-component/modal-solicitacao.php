<div class="modal-adocao-pi" id="modalAdocaoPi">

    <div class="modal-adocao-pi-box">

        <div class="modal-adocao-pi-topo">
            <h2>Detalhes da Solicitação</h2>

            <button type="button" onclick="fecharModalAdocao()">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <div class="modal-adocao-pi-grid">

            <div class="modal-adocao-pi-card">
                <h3>Adotante</h3>

                <div class="modal-adocao-pi-user">

                    <img id="detalheFotoAdotante"
                         src="/ConectaPet/app/Views/assets/img/car.jpg"
                         alt="Foto do adotante">

                    <div>
                        <p><strong id="detalheNomeAdotante">Carregando...</strong></p>
                        <p id="detalheEmailAdotante"></p>
                        <p id="detalheTelefoneAdotante"></p>
                        <p id="detalheCpfAdotante"></p>
                    </div>

                </div>
            </div>

            <div class="modal-adocao-pi-card">
                <h3>Endereço</h3>
                <p>Endereço não informado no cadastro.</p>
            </div>

            <div class="modal-adocao-pi-card">
                <h3>Animal Solicitado</h3>

                <div class="modal-adocao-pi-animal">

                    <img id="detalheFotoAnimal"
                         src="/ConectaPet/app/Views/assets/img/dog-card.png"
                         alt="Foto do animal">

                    <div>
                        <p><strong id="detalheNomeAnimal"></strong></p>
                        <p id="detalheTipoAnimal"></p>
                        <p id="detalheIdadeAnimal"></p>
                    </div>

                </div>
            </div>

            <div class="modal-adocao-pi-card">
                <h3>Motivação</h3>
                <p>Não há uma resposta de motivação cadastrada no questionário.</p>
            </div>

        </div>

        <div class="modal-adocao-pi-footer">

            <button type="button" class="btn-recusar-pi">
                Recusar
            </button>

            <button type="button" class="btn-aprovar-pi">
                Aprovar
            </button>

        </div>

    </div>

</div>


<div class="modal-questionario" id="modalQuestionario">

    <div class="modal-questionario-box">

        <div class="modal-questionario-topo">

            <h2>Questionário do Adotante</h2>

            <button type="button" onclick="fecharModalQuestionario()">
                <i class="fas fa-times"></i>
            </button>

        </div>

        <div class="grupo-questionario">
            <h3>🏠 Residência</h3>

            <p><strong>Tipo de moradia:</strong> <span id="qTipoResidencia"></span></p>
            <p><strong>Situação do imóvel:</strong> <span id="qSituacaoImovel"></span></p>
            <p><strong>Possui animais:</strong> <span id="qPossuiAnimais"></span></p>
            <p><strong>Permite animais:</strong> <span id="qPermiteAnimais"></span></p>
            <p><strong>Estrutura:</strong> <span id="qEstrutura"></span></p>
        </div>

        <div class="grupo-questionario">
            <h3>👨‍👩‍👧 Família</h3>

            <p><strong>Pessoas na casa:</strong> <span id="qQuantidadePessoas"></span></p>
            <p><strong>Há crianças:</strong> <span id="qCriancas"></span></p>
            <p><strong>Quantidade de crianças:</strong> <span id="qNumeroCriancas"></span></p>
            <p><strong>Todos concordam:</strong> <span id="qTodosConcordam"></span></p>
        </div>

        <div class="grupo-questionario">
            <h3>🐶 Experiência</h3>

            <p><strong>Já teve animais:</strong> <span id="qTeveAnimais"></span></p>
            <p><strong>Possui outros animais:</strong> <span id="qExperienciaPossuiAnimais"></span></p>
            <p><strong>Quais:</strong> <span id="qDescricaoAnimais"></span></p>
            <p><strong>Vacinação:</strong> <span id="qAnimaisVacinados"></span></p>
        </div>

        <div class="grupo-questionario">
            <h3>📅 Rotina</h3>

            <p><strong>Tempo sozinho:</strong> <span id="qHorasSozinho"></span></p>
            <p><strong>Responsável:</strong> <span id="qResponsavel"></span></p>
            <p><strong>Condições financeiras:</strong> <span id="qCondicoes"></span></p>
        </div>

    </div>

</div>