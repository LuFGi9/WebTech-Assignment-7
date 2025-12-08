<article>
    <section>
        <form action="/?location=kurse&action=create" method="POST">
            <div class="form-group">
                <label for="coursename">Kursname</label>
                <input type="text" class="form-control" id="coursename" placeholder="Enter email" name="name">
            </div>
            <div class="form-group">
                <label for="exampleInputPassword1">Kursbeschreibung</label>
                <textarea class="form-control" id="coursedescription" name="desc"></textarea>
            </div>
            <div class="form-group">
                <label for="password">Passwort</label>
                <input type="password" class="form-control" id="password" placeholder="Password" name="pw">
            </div>
            <button type="submit" id="create" class="btn btn-primary">Anlegen</button>
        </form>
    </section>

    <section>
        <table id="table" class="table">
            <tr>
                <th> Kursname </th>
                <th> Kursbeschreibung </th>
                <th> Passwort </th>
                <th> Löschen </th>
            </tr>
            <?php
            // your code here
            ?>
            <!--
                <tr>
                    <td> Schwimmen </td>
                    <td> Hallenschwimmen </td>
                    <td> <input class="text" type="password"> </td>
                    <td> <button> Löschen </button> </td>
                </tr>
                <tr>
                    <td> Kontakthüpfen </td>
                    <td> Hüpfe dir deine Kontakte </td>
                    <td> <input class="text" type="password"> </td>
                    <td> <button> Löschen </button> </td>
                </tr>
            -->
        </table>
    </section>
</article>