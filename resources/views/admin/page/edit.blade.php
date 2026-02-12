<p>Description</p>
<textarea id="editor" name="text"><?= $data['text']; ?></textarea>
<br>


	<div class="input-field col s6">
        <input  id="first_name" placeholder="title" name="title" value="<?= $data['title']; ?>" type="text" class="validate" readonly="readonly">
        <b><p style="color: red;" id="title"></p></b>
    </div> 

<script>
        CKEDITOR.replace( 'editor' );
</script>




 <input type="hidden" name="id" value="<?= $data['id'];  ?>">
 


