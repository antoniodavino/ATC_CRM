<div class="container-fluid" style="padding:30px;">
    <h3>Genera Slot Agenda</h3>
    <form method="POST">
        <p>Tipo Agenda:
        <select name="agenda_type_id">
        {foreach from=$AGENDA_TYPES item=type}
            <option value="{$type.id}">{$type.name}</option>
        {/foreach}
        </select></p>
        <p><input type="submit" value="Genera"></p>
    </form>
</div>
