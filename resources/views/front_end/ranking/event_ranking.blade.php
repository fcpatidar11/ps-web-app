<div class="tab-content" id="nav-tabContent">
            <div class="tab-pane fade show active" id="overall-ranking1" role="tabpanel" aria-labelledby="nav-home-tab">
              <div class="gr-table row">
                <div class="col-sm-6">
                  <h3><span>Male</span></h3>
                  <table class="table table-striped">
                    <thead>
                      <tr>
                        <th>Rank</th>
                        <th></th>
                        <th>Athlete Name</th>
                        <th>Event Points</th>
                      </tr>
                    </thead>
                    <tbody>
                      <!-- ngRepeat: (key, item) in tabs[1].content.male -->
                      <?php foreach ($variable as $key => $value) { ?>
                      	  <tr class="ng-scope">
	                        <td class="ng-binding"><?php $key; ?></td>
	                        <td class="arrow"></td>
	                        <td><a href="#" class="ng-binding"><?= $value->athlete; ?></a></td>
	                        <td class="ng-binding"><?= $value->points; ?></td>
	                      </tr>
                      <?php } ?>
                      
                    </tbody>
                    <tfoot>
                      <tr>
                        <td class="tb-foot" colspan="4"><a target="_blank" href="#">View Complete List</a></td>
                      </tr>
                    </tfoot>
                  </table>
                </div>
              </div>
            </div>
            <div class="tab-pane fade" id="overall-ranking2" role="tabpanel" aria-labelledby="nav-profile-tab">...</div>
            <div class="tab-pane fade" id="overall-ranking3" role="tabpanel" aria-labelledby="nav-contact-tab">...</div>
            <div class="tab-pane fade" id="overall-ranking4" role="tabpanel" aria-labelledby="nav-contact-tab">...</div>
            <div class="tab-pane fade" id="overall-ranking5" role="tabpanel" aria-labelledby="nav-contact-tab">...</div>
          </div>