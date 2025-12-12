
<div class="box">
    <div class="head">
        <h1><?php echo __('User Permission Rights'); ?></h1>
        <form method="post" action="<?php echo url_for('admin/userPermisionrigts') ?>">
      <table class="table">
        <thead>
          <tr>
            <th>Screen</th>
            <?php foreach ($roles as $role): ?>
              <th><?php echo $role['name'] ?></th>
            <?php endforeach; ?>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($screens as $screen): ?>
            <tr>
              <td><?php echo $screen['name'] ?> <small>(<?php echo $screen['action_url'] ?>)</small></td>
              <?php foreach ($roles as $role): 
                $perm = isset($permissions[$role['id']][$screen['id']]) ? $permissions[$role['id']][$screen['id']] : [];
              ?>
              <td>
                <label><input type="checkbox" name="permissions[<?php echo $role['id'] ?>][<?php echo $screen['id'] ?>][read]" <?php echo (!empty($perm['can_read'])) ? 'checked' : '' ?>> Read</label><br>
                <label><input type="checkbox" name="permissions[<?php echo $role['id'] ?>][<?php echo $screen['id'] ?>][create]" <?php echo (!empty($perm['can_create'])) ? 'checked' : '' ?>> Create</label><br>
                <label><input type="checkbox" name="permissions[<?php echo $role['id'] ?>][<?php echo $screen['id'] ?>][update]" <?php echo (!empty($perm['can_update'])) ? 'checked' : '' ?>> Update</label><br>
                <label><input type="checkbox" name="permissions[<?php echo $role['id'] ?>][<?php echo $screen['id'] ?>][delete]" <?php echo (!empty($perm['can_delete'])) ? 'checked' : '' ?>> Delete</label>
              </td>
              <?php endforeach; ?>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>

      <br>
      <input type="submit" class="btn btn-primary" value="Save Permissions">
    </form>
    
    </div>
    <div class="inner">
        <p><?php echo $message; ?></p>
    </div>
</div>
