document.addEventListener("DOMContentLoaded", function () {

    // ABRIR MODAL
    window.abrirModal = function () {
        document.getElementById("modalExport").style.display = "flex";
    };

    // FECHAR MODAL
    window.fecharModal = function () {
        document.getElementById("modalExport").style.display = "none";
    };

    // EXPORTAR RELATÓRIO
    window.exportarRelatorio = function () {
        const csv = document.getElementById("csvCheck").checked;

        if (csv) {
            window.location.href = "../../../../verificacoes/adm/exportar-relatorio.php";
        } else {
            alert("Selecione um formato de exportação!");
            return;
        }

        fecharModal();
    };
});