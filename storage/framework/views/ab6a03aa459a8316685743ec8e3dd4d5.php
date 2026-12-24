<div style="min-height: 100vh; background: #f8fafc; padding: 1.5rem; max-width: 100%; overflow-x: hidden;">
    <!-- Welcome Header -->
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <div>
            <h1 style="font-size: 1.875rem; font-weight: 700; color: #1e293b; margin-bottom: 0.25rem;">
                Welcome Back 👋
            </h1>
            <p style="color: #64748b; font-size: 0.875rem;">Here's what's happening with your fountain system today</p>
        </div>
        <div style="display: flex; align-items: center; gap: 1rem;">
            <button style="padding: 0.5rem; background: white; border-radius: 0.5rem; border: none; cursor: pointer;">
                🔔
            </button>
            <div style="text-align: right; font-size: 0.75rem; color: #64748b;">
                <div><?php echo e(now()->format('d M Y')); ?></div>
                <div style="font-weight: 600; color: #1e293b;"><?php echo e(now()->format('H:i:s')); ?></div>
            </div>
        </div>
    </div>

    <!-- Stats Cards with Mini Charts -->
    <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 1rem; margin-bottom: 1.5rem;">
        <!-- Card 1: Total Shows - Blue -->
        <div style="background: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%); border-radius: 1rem; padding: 1.25rem; position: relative; overflow: hidden;">
            <div style="display: flex; align-items: start; justify-content: space-between; margin-bottom: 1rem;">
                <div style="width: 2.5rem; height: 2.5rem; background: #3b82f6; border-radius: 0.75rem; display: flex; align-items: center; justify-content: center; font-size: 1.25rem;">
                    🎵
                </div>
                <div style="text-align: right;">
                    <div style="font-size: 2rem; font-weight: 700; color: #1e40af;"><?php echo e($totalShows); ?></div>
                    <div style="font-size: 0.75rem; color: #1e40af; font-weight: 500;">Total Shows</div>
                </div>
            </div>
            <div style="display: flex; align-items: center; gap: 0.25rem; font-size: 0.75rem; color: #1e40af; font-weight: 600;">
                <span>↗ Active <?php echo e($totalShows); ?></span>
            </div>
            <!-- Mini chart decoration -->
            <svg style="position: absolute; bottom: -10px; right: -10px; opacity: 0.2;" width="100" height="60" viewBox="0 0 100 60">
                <path d="M0,40 L20,35 L40,45 L60,30 L80,38 L100,25" stroke="#3b82f6" stroke-width="3" fill="none"/>
            </svg>
        </div>

        <!-- Card 2: Schedules - Purple -->
        <div style="background: linear-gradient(135deg, #e9d5ff 0%, #d8b4fe 100%); border-radius: 1rem; padding: 1.25rem; position: relative; overflow: hidden;">
            <div style="display: flex; align-items: start; justify-content: space-between; margin-bottom: 1rem;">
                <div style="width: 2.5rem; height: 2.5rem; background: #a855f7; border-radius: 0.75rem; display: flex; align-items: center; justify-content: center; font-size: 1.25rem;">
                    📅
                </div>
                <div style="text-align: right;">
                    <div style="font-size: 2rem; font-weight: 700; color: #7e22ce;"><?php echo e($totalSchedules); ?></div>
                    <div style="font-size: 0.75rem; color: #7e22ce; font-weight: 500;">Schedules</div>
                </div>
            </div>
            <div style="display: flex; gap: 0.5rem; font-size: 0.7rem; font-weight: 600;">
                <span style="color: #7e22ce;">✓ Next: <?php echo e($pendingSchedules); ?></span>
                <span style="color: #7e22ce;">⏳ Done: <?php echo e($completedSchedules); ?></span>
            </div>
            <svg style="position: absolute; bottom: -10px; right: -10px; opacity: 0.2;" width="80" height="60" viewBox="0 0 80 60">
                <rect x="5" y="40" width="8" height="15" fill="#a855f7"/>
                <rect x="20" y="30" width="8" height="25" fill="#a855f7"/>
                <rect x="35" y="20" width="8" height="35" fill="#a855f7"/>
                <rect x="50" y="25" width="8" height="30" fill="#a855f7"/>
            </svg>
        </div>

        <!-- Card 3: Completed Shows - Green -->
        <div style="background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%); border-radius: 1rem; padding: 1.25rem; position: relative; overflow: hidden;">
            <div style="display: flex; align-items: start; justify-content: space-between; margin-bottom: 1rem;">
                <div style="width: 2.5rem; height: 2.5rem; background: #10b981; border-radius: 0.75rem; display: flex; align-items: center; justify-content: center; font-size: 1.25rem;">
                    ✅
                </div>
                <div style="text-align: right;">
                    <div style="font-size: 2rem; font-weight: 700; color: #047857;"><?php echo e($completedSchedules); ?></div>
                    <div style="font-size: 0.75rem; color: #047857; font-weight: 500;">Completed</div>
                </div>
            </div>
            <div style="font-size: 0.75rem; color: #047857; font-weight: 600;">
                ⚡ Shows Played
            </div>
            <svg style="position: absolute; bottom: 0; right: 0; opacity: 0.2;" width="100" height="60" viewBox="0 0 100 60">
                <rect x="10" y="35" width="6" height="20" fill="#10b981"/>
                <rect x="20" y="25" width="6" height="30" fill="#10b981"/>
                <rect x="30" y="30" width="6" height="25" fill="#10b981"/>
                <rect x="40" y="20" width="6" height="35" fill="#10b981"/>
                <rect x="50" y="15" width="6" height="40" fill="#10b981"/>
                <rect x="60" y="10" width="6" height="45" fill="#10b981"/>
                <rect x="70" y="5" width="6" height="50" fill="#10b981"/>
                <rect x="80" y="8" width="6" height="47" fill="#10b981"/>
            </svg>
        </div>

        <!-- Card 4: Activities - Orange -->
        <div style="background: linear-gradient(135deg, #fed7aa 0%, #fdba74 100%); border-radius: 1rem; padding: 1.25rem; position: relative; overflow: hidden;">
            <div style="display: flex; align-items: start; justify-content: space-between; margin-bottom: 1rem;">
                <div style="width: 2.5rem; height: 2.5rem; background: #f97316; border-radius: 0.75rem; display: flex; align-items: center; justify-content: center; font-size: 1.25rem;">
                    📊
                </div>
                <div style="text-align: right;">
                    <div style="font-size: 2rem; font-weight: 700; color: #c2410c;"><?php echo e($totalActivities); ?></div>
                    <div style="font-size: 0.75rem; color: #c2410c; font-weight: 500;">Activities</div>
                </div>
            </div>
            <div style="font-size: 0.75rem; color: #c2410c; font-weight: 600;">
                ↗ Last 24h
            </div>
            <svg style="position: absolute; bottom: -5px; right: -5px; opacity: 0.2;" width="100" height="60" viewBox="0 0 100 60">
                <path d="M0,50 Q25,20 50,40 T100,30" stroke="#f97316" stroke-width="3" fill="none"/>
                <path d="M0,50 Q25,20 50,40 T100,30 L100,60 L0,60 Z" fill="#f97316" opacity="0.3"/>
            </svg>
        </div>
    </div>

    <!-- Charts Row 1: Daily Activity & Schedules by Hour -->
    <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 1.5rem; margin-bottom: 1.5rem;">
        <!-- Daily Activity Trend -->
        <div style="background: white; border-radius: 1rem; padding: 1.5rem; box-shadow: 0 1px 3px rgba(0,0,0,0.1); min-width: 0;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
                <h3 style="font-size: 1rem; font-weight: 700; color: #1e293b; display: flex; align-items: center; gap: 0.5rem;">
                    <span style="font-size: 1.25rem;">📈</span> Daily Activity Trend
                </h3>
                <span style="font-size: 0.75rem; color: #94a3b8;">Last 30 days</span>
            </div>
            <div style="height: 13rem;">
                <canvas id="dailyUsageChart"></canvas>
            </div>
        </div>

        <!-- Schedules by Hour (REAL DATA) -->
        <div style="background: white; border-radius: 1rem; padding: 1.5rem; box-shadow: 0 1px 3px rgba(0,0,0,0.1); min-width: 0;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
                <h3 style="font-size: 1rem; font-weight: 700; color: #1e293b; display: flex; align-items: center; gap: 0.5rem;">
                    <span style="font-size: 1.25rem;">🕐</span> Schedules by Hour
                </h3>
                <span style="font-size: 0.75rem; color: #94a3b8;">When shows are scheduled</span>
            </div>
            <div style="height: 13rem;">
                <canvas id="schedulesByHourChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Charts Row 2: Activity Distribution & Top Shows -->
    <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 1.5rem; margin-bottom: 1.5rem;">
        <!-- Activity Distribution -->
        <div style="background: white; border-radius: 1rem; padding: 1.5rem; box-shadow: 0 1px 3px rgba(0,0,0,0.1); min-width: 0;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
                <h3 style="font-size: 1rem; font-weight: 700; color: #1e293b; display: flex; align-items: center; gap: 0.5rem;">
                    <span style="font-size: 1.25rem;">📊</span> Activity Distribution
                </h3>
            </div>
            <div style="height: 16rem; display: flex; align-items: center; justify-content: center;">
                <canvas id="activityTypeChart" style="max-height: 14rem;"></canvas>
            </div>
        </div>

        <!-- Top Played Shows -->
        <div style="background: white; border-radius: 1rem; padding: 1.5rem; box-shadow: 0 1px 3px rgba(0,0,0,0.1); min-width: 0;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
                <h3 style="font-size: 1rem; font-weight: 700; color: #1e293b; display: flex; align-items: center; gap: 0.5rem;">
                    <span style="font-size: 1.25rem;">⭐</span> Top Played Shows
                </h3>
                <a href="#" style="font-size: 0.75rem; color: #3b82f6; text-decoration: none; font-weight: 600;">View All</a>
            </div>
            <!-- Scrollable container with EXACT fixed height matching chart cards -->
            <div style="height: 16rem; overflow-y: auto; overflow-x: hidden; padding-right: 0.5rem;">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $topPlayedShows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                <div style="display: flex; align-items: center; gap: 0.875rem; padding: 0.625rem; background: #f8fafc; border-radius: 0.75rem; margin-bottom: 0.5rem;">
                    <!-- Ranking Badge -->
                    <div style="width: 2rem; height: 2rem; background: linear-gradient(135deg, <?php echo e($loop->iteration == 1 ? '#3b82f6, #1e40af' : ($loop->iteration == 2 ? '#8b5cf6, #6d28d9' : '#10b981, #059669')); ?>); border-radius: 0.5rem; display: flex; align-items: center; justify-content: center; color: white; font-weight: 700; font-size: 0.9375rem; flex-shrink: 0;">
                        <?php echo e($loop->iteration); ?>

                    </div>
                    
                    <!-- Show Thumbnail - Small Compact Size -->
                    <div style="
                        width: 4.5rem; 
                        height: 3rem; 
                        border-radius: 0.625rem; 
                        flex-shrink: 0;
                        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
                        position: relative;
                        overflow: hidden;
                        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                    ">
                        <?php
                            // Use thumbnail if exists, otherwise use auto_thumbnail
                            $thumbnailPath = $item->show->thumbnail ?? $item->show->auto_thumbnail ?? null;
                            
                            if ($thumbnailPath) {
                                // Check if thumbnail starts with 'image/' (public/image folder)
                                $thumbnailUrl = str_starts_with($thumbnailPath, 'image/') 
                                    ? asset($thumbnailPath)
                                    : asset('storage/' . $thumbnailPath);
                            }
                        ?>
                        
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($thumbnailPath): ?>
                            <img src="<?php echo e($thumbnailUrl); ?>" 
                                 alt="<?php echo e($item->show->name); ?>"
                                 style="width: 100%; height: 100%; object-fit: cover;">
                        <?php else: ?>
                            <!-- Placeholder with fountain icon if no thumbnail -->
                            <div style="width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; background: linear-gradient(135deg, #3b82f6 0%, #1e40af 100%);">
                                <span style="font-size: 1.25rem;">⛲</span>
                            </div>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                    
                    <!-- Show Info -->
                    <div style="flex: 1; min-width: 0; max-width: 100%; overflow: hidden;">
                        <p style="font-weight: 600; color: #1e293b; font-size: 0.8125rem; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; margin-bottom: 0.25rem; line-height: 1.2; max-width: 100%;"><?php echo e(Str::limit($item->show->name ?? 'Unknown Show', 45)); ?></p>
                        <div style="display: flex; align-items: center; gap: 0.375rem;">
                            <span style="color: #3b82f6; font-size: 0.6875rem;">▶</span>
                            <p style="font-size: 0.6875rem; color: #94a3b8;"><?php echo e($item->play_count); ?> plays</p>
                        </div>
                    </div>
                    
                    <!-- Play Count Badge -->
                    <div style="background: #dbeafe; color: #1e40af; padding: 0.3125rem 0.625rem; border-radius: 0.375rem; font-size: 0.6875rem; font-weight: 700; flex-shrink: 0;">
                        <?php echo e($item->play_count); ?>x
                    </div>
                </div>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                <div style="text-align: center; padding: 3rem 1rem; color: #94a3b8;">
                    <div style="font-size: 3rem; margin-bottom: 0.5rem;">🎵</div>
                    <p style="font-size: 0.875rem; font-weight: 600; color: #64748b;">No shows played yet</p>
                </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Recent Activity Logs -->
    <div style="background: white; border-radius: 1rem; padding: 1.5rem; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
            <h3 style="font-size: 1rem; font-weight: 700; color: #1e293b; display: flex; align-items: center; gap: 0.5rem;">
                <span style="font-size: 1.25rem;">📋</span> Recent Activity Logs
            </h3>
            <div style="display: flex; align-items: center; gap: 1rem;">
                <div style="font-size: 0.75rem; color: #64748b;">
                    Showing <?php echo e(($currentPage - 1) * $perPage + 1); ?>-<?php echo e(min($currentPage * $perPage, $totalActivities)); ?> of <?php echo e($totalActivities); ?>

                </div>
                <div style="display: flex; gap: 0.5rem;">
                    <!-- Delete Current Page Button -->
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($activityLogs->count() > 0): ?>
                    <button 
                        wire:click="deleteCurrentPage"
                        wire:confirm="Delete <?php echo e($activityLogs->count()); ?> logs from page <?php echo e($currentPage); ?>?"
                        style="padding: 0.5rem 0.75rem; border-radius: 0.5rem; border: 1px solid #fecaca; background: #fef2f2; color: #dc2626; font-size: 0.75rem; font-weight: 600; cursor: pointer; transition: all 0.2s; display: flex; align-items: center; gap: 0.375rem;"
                        onmouseover="this.style.background='#fee2e2'" 
                        onmouseout="this.style.background='#fef2f2'"
                    >
                        <svg style="width: 0.875rem; height: 0.875rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                        </svg>
                        Delete Page
                    </button>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    
                    <!-- Delete All Button -->
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($totalActivities > 0): ?>
                    <button 
                        wire:click="deleteAllLogs"
                        wire:confirm="⚠️ WARNING: This will delete ALL <?php echo e($totalActivities); ?> activity logs permanently! Are you sure?"
                        style="padding: 0.5rem 0.75rem; border-radius: 0.5rem; border: 1px solid #b91c1c; background: #dc2626; color: white; font-size: 0.75rem; font-weight: 600; cursor: pointer; transition: all 0.2s; display: flex; align-items: center; gap: 0.375rem;"
                        onmouseover="this.style.background='#b91c1c'" 
                        onmouseout="this.style.background='#dc2626'"
                    >
                        <svg style="width: 0.875rem; height: 0.875rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                        </svg>
                        Delete All
                    </button>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            </div>
        </div>
        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="border-bottom: 2px solid #e2e8f0;">
                        <th style="text-align: left; padding: 0.75rem 1rem; font-size: 0.75rem; font-weight: 600; color: #64748b; text-transform: uppercase;">Time</th>
                        <th style="text-align: left; padding: 0.75rem 1rem; font-size: 0.75rem; font-weight: 600; color: #64748b; text-transform: uppercase;">Action</th>
                        <th style="text-align: left; padding: 0.75rem 1rem; font-size: 0.75rem; font-weight: 600; color: #64748b; text-transform: uppercase;">Description</th>
                        <th style="text-align: left; padding: 0.75rem 1rem; font-size: 0.75rem; font-weight: 600; color: #64748b; text-transform: uppercase;">IP Address</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $activityLogs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $log): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <tr style="border-bottom: 1px solid #f1f5f9;">
                        <td style="padding: 0.75rem 1rem; font-size: 0.8125rem; color: #475569;"><?php echo e($log->created_at->format('d/m/Y H:i')); ?></td>
                        <td style="padding: 0.75rem 1rem;">
                            <span style="display: inline-block; padding: 0.25rem 0.75rem; border-radius: 0.375rem; font-size: 0.75rem; font-weight: 600;
                                <?php if(str_contains($log->action, 'Pump')): ?> background: #dbeafe; color: #1e40af;
                                <?php elseif(str_contains($log->action, 'LED')): ?> background: #fef3c7; color: #92400e;
                                <?php elseif(str_contains($log->action, 'Schedule')): ?> background: #d1fae5; color: #065f46;
                                <?php else: ?> background: #e0e7ff; color: #3730a3;
                                <?php endif; ?>
                            "><?php echo e($log->action); ?></span>
                        </td>
                        <td style="padding: 0.75rem 1rem; font-size: 0.8125rem; color: #475569;"><?php echo e(Str::limit($log->description, 50)); ?></td>
                        <td style="padding: 0.75rem 1rem; font-size: 0.75rem; color: #94a3b8; font-family: monospace;"><?php echo e($log->ip_address); ?></td>
                    </tr>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    <tr>
                        <td colspan="4" style="text-align: center; padding: 3rem; color: #94a3b8;">
                            <div style="font-size: 3rem; margin-bottom: 0.5rem;">📋</div>
                            <p style="font-size: 0.875rem; font-weight: 600; color: #64748b;">No activity logs yet</p>
                        </td>
                    </tr>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </tbody>
            </table>
        </div>
        
        <!-- Pagination -->
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($totalPages > 1): ?>
        <div style="display: flex; justify-content: between; align-items: center; margin-top: 1.5rem; padding-top: 1rem; border-top: 1px solid #e2e8f0;">
            <div style="flex: 1;">
                <span style="font-size: 0.875rem; color: #64748b;">
                    Page <?php echo e($currentPage); ?> of <?php echo e($totalPages); ?>

                </span>
            </div>
            <div style="display: flex; gap: 0.5rem;">
                <!-- Previous Button -->
                <button 
                    wire:click="previousPage" 
                    <?php if($currentPage <= 1): ?> disabled <?php endif; ?>
                    style="padding: 0.5rem 1rem; border-radius: 0.5rem; border: 1px solid #e2e8f0; background: <?php echo e($currentPage <= 1 ? '#f1f5f9' : 'white'); ?>; color: <?php echo e($currentPage <= 1 ? '#cbd5e1' : '#475569'); ?>; font-size: 0.875rem; font-weight: 600; cursor: <?php echo e($currentPage <= 1 ? 'not-allowed' : 'pointer'); ?>; transition: all 0.2s;"
                    <?php echo e($currentPage <= 1 ? '' : 'onmouseover="this.style.background=\'#f8fafc\'" onmouseout="this.style.background=\'white\'"'); ?>

                >
                    ← Previous
                </button>
                
                <!-- Page Numbers -->
                <div style="display: flex; gap: 0.25rem;">
                    <?php
                        $startPage = max(1, $currentPage - 2);
                        $endPage = min($totalPages, $currentPage + 2);
                    ?>
                    
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($startPage > 1): ?>
                        <button wire:click="goToPage(1)" style="padding: 0.5rem 0.75rem; border-radius: 0.5rem; border: 1px solid #e2e8f0; background: white; color: #475569; font-size: 0.875rem; font-weight: 600; cursor: pointer;" onmouseover="this.style.background='#f8fafc'" onmouseout="this.style.background='white'">1</button>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($startPage > 2): ?>
                            <span style="padding: 0.5rem 0.5rem; color: #cbd5e1;">...</span>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php for($i = $startPage; $i <= $endPage; $i++): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <button 
                            wire:click="goToPage(<?php echo e($i); ?>)"
                            style="padding: 0.5rem 0.75rem; border-radius: 0.5rem; border: 1px solid <?php echo e($i === $currentPage ? '#3b82f6' : '#e2e8f0'); ?>; background: <?php echo e($i === $currentPage ? '#3b82f6' : 'white'); ?>; color: <?php echo e($i === $currentPage ? 'white' : '#475569'); ?>; font-size: 0.875rem; font-weight: 600; cursor: pointer; min-width: 2.5rem;"
                            <?php echo e($i === $currentPage ? '' : 'onmouseover="this.style.background=\'#f8fafc\'" onmouseout="this.style.background=\'white\'"'); ?>

                        >
                            <?php echo e($i); ?>

                        </button>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endfor; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($endPage < $totalPages): ?>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($endPage < $totalPages - 1): ?>
                            <span style="padding: 0.5rem 0.5rem; color: #cbd5e1;">...</span>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        <button wire:click="goToPage(<?php echo e($totalPages); ?>)" style="padding: 0.5rem 0.75rem; border-radius: 0.5rem; border: 1px solid #e2e8f0; background: white; color: #475569; font-size: 0.875rem; font-weight: 600; cursor: pointer;" onmouseover="this.style.background='#f8fafc'" onmouseout="this.style.background='white'"><?php echo e($totalPages); ?></button>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
                
                <!-- Next Button -->
                <button 
                    wire:click="nextPage"
                    <?php if($currentPage >= $totalPages): ?> disabled <?php endif; ?>
                    style="padding: 0.5rem 1rem; border-radius: 0.5rem; border: 1px solid #e2e8f0; background: <?php echo e($currentPage >= $totalPages ? '#f1f5f9' : 'white'); ?>; color: <?php echo e($currentPage >= $totalPages ? '#cbd5e1' : '#475569'); ?>; font-size: 0.875rem; font-weight: 600; cursor: <?php echo e($currentPage >= $totalPages ? 'not-allowed' : 'pointer'); ?>; transition: all 0.2s;"
                    <?php echo e($currentPage >= $totalPages ? '' : 'onmouseover="this.style.background=\'#f8fafc\'" onmouseout="this.style.background=\'white\'"'); ?>

                >
                    Next →
                </button>
            </div>
        </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>
</div>

<?php $__env->startPush('scripts'); ?>
<script>
// Check if Chart.js is loaded
if (typeof Chart === 'undefined') {
    console.error('❌ Chart.js is not loaded! Charts will not work.');
} else {
    console.log('✅ Chart.js version:', Chart.version);
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    console.log('📊 DOMContentLoaded - Initializing Analytics Charts...');
    
    if (typeof Chart === 'undefined') {
        console.error('❌ Chart.js not available after DOMContentLoaded');
        return;
    }
    
    setTimeout(initCharts, 100);
});

// Reinitialize on Livewire navigation
document.addEventListener('livewire:navigated', function() {
    console.log('🔄 Livewire navigated - reinitializing charts');
    setTimeout(initCharts, 200);
});

// IMPORTANT: Reinitialize charts after Livewire updates the component
document.addEventListener('livewire:initialized', () => {
    Livewire.on('chartDataUpdated', () => {
        console.log('🔄 Chart data updated by Livewire - reinitializing...');
        setTimeout(initCharts, 100);
    });
});

function initCharts() {
    console.log('🎨 Running initCharts()');
    
    // Check Chart.js availability
    if (typeof Chart === 'undefined') {
        console.error('❌ Chart is not defined! Cannot initialize charts.');
        return;
    }
    
    // Destroy existing charts safely
    if (window.dailyChart && typeof window.dailyChart.destroy === 'function') {
        console.log('🗑️ Destroying old daily chart');
        try {
            window.dailyChart.destroy();
        } catch(e) {
            console.warn('Failed to destroy daily chart:', e);
        }
        window.dailyChart = null;
    }
    if (window.powerChart && typeof window.powerChart.destroy === 'function') {
        console.log('🗑️ Destroying old power chart');
        try {
            window.powerChart.destroy();
        } catch(e) {
            console.warn('Failed to destroy power chart:', e);
        }
        window.powerChart = null;
    }
    if (window.activityTypeChart && typeof window.activityTypeChart.destroy === 'function') {
        console.log('🗑️ Destroying old activity chart');
        try {
            window.activityTypeChart.destroy();
        } catch(e) {
            console.warn('Failed to destroy activity chart:', e);
        }
        window.activityTypeChart = null;
    }
    
    // Daily Usage Chart
    var dailyCtx = document.getElementById('dailyUsageChart');
    console.log('📈 Daily chart canvas:', dailyCtx ? 'Found' : 'NOT FOUND');
    
    if (dailyCtx) {
        try {
            var dailyLabels = <?php echo json_encode($dailyUsage->pluck('date')->reverse()->values()); ?>;
            var dailyData = <?php echo json_encode($dailyUsage->pluck('count')->reverse()->values()); ?>;
            
            console.log('📈 Daily chart data:', {
                labels: dailyLabels,
                data: dailyData,
                labelsCount: dailyLabels.length,
                dataCount: dailyData.length
            });
            
            if (dailyLabels.length > 0 && dailyData.length > 0) {
                window.dailyChart = new Chart(dailyCtx, {
                    type: 'line',
                    data: {
                        labels: dailyLabels,
                        datasets: [{
                            label: 'Activities',
                            data: dailyData,
                            borderColor: '#3b82f6',
                            backgroundColor: 'rgba(59, 130, 246, 0.1)',
                            borderWidth: 3,
                            tension: 0.4,
                            fill: true,
                            pointBackgroundColor: '#3b82f6',
                            pointBorderColor: '#fff',
                            pointBorderWidth: 2,
                            pointRadius: 4
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: { 
                            legend: { display: false },
                            tooltip: {
                                backgroundColor: 'rgba(0, 0, 0, 0.8)',
                                padding: 12,
                                titleColor: '#fff',
                                bodyColor: '#fff'
                            }
                        },
                        scales: {
                            y: { 
                                beginAtZero: true,
                                grid: { color: 'rgba(0, 0, 0, 0.05)' },
                                ticks: { color: '#64748b' }
                            },
                            x: { 
                                grid: { display: false },
                                ticks: { color: '#64748b' }
                            }
                        }
                    }
                });
                console.log('✅ Daily chart created successfully!', window.dailyChart);
            } else {
                console.warn('⚠️ No daily data available - showing empty state');
                dailyCtx.parentElement.innerHTML = '<div style="display:flex;align-items:center;justify-content:center;height:100%;color:#94a3b8;font-size:14px;flex-direction:column;"><div style="font-size:48px;margin-bottom:10px;">📊</div><div>No activity data yet</div><div style="font-size:12px;color:#cbd5e1;margin-top:5px;">Data will appear when you use the system</div></div>';
            }
        } catch(e) {
            console.error('❌ Daily chart error:', e);
            console.error('Error stack:', e.stack);
        }
    } else {
        console.error('❌ Daily chart canvas element not found!');
    }

    // Schedules by Hour Chart (REAL DATA)
    var schedulesByHourCtx = document.getElementById('schedulesByHourChart');
    console.log('🕐 Schedules by hour chart canvas:', schedulesByHourCtx ? 'Found' : 'NOT FOUND');
    
    if (schedulesByHourCtx) {
        try {
            // Prepare data: Hour labels from 0-23
            var schedulesByHourData = <?php echo json_encode($schedulesByHour); ?>;
            var hoursLabels = [];
            var hoursData = [];
            
            // Create array 0-23 hours
            for (var h = 0; h < 24; h++) {
                hoursLabels.push(h + ':00');
                var found = schedulesByHourData.find(item => item.hour == h);
                hoursData.push(found ? found.count : 0);
            }
            
            console.log('🕐 Schedules by hour data:', {
                labels: hoursLabels,
                data: hoursData
            });
            
            if (hoursData.some(v => v > 0)) {
                window.schedulesByHourChart = new Chart(schedulesByHourCtx, {
                    type: 'bar',
                    data: {
                        labels: hoursLabels,
                        datasets: [{
                            label: 'Schedules',
                            data: hoursData,
                            backgroundColor: 'rgba(168, 85, 247, 0.8)',
                            borderRadius: 4,
                            hoverBackgroundColor: 'rgba(168, 85, 247, 1)'
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: { 
                            legend: { display: false },
                            tooltip: {
                                backgroundColor: 'rgba(0, 0, 0, 0.8)',
                                padding: 12,
                                callbacks: {
                                    label: function(context) {
                                        return 'Schedules: ' + context.parsed.y;
                                    }
                                }
                            }
                        },
                        scales: {
                            y: { 
                                beginAtZero: true,
                                grid: { color: 'rgba(0, 0, 0, 0.05)' },
                                ticks: { 
                                    color: '#64748b',
                                    stepSize: 1
                                }
                            },
                            x: {
                                grid: { display: false },
                                ticks: { color: '#64748b' }
                            }
                        }
                    }
                });
                console.log('✅ Schedules by hour chart created successfully!', window.schedulesByHourChart);
            } else {
                console.warn('⚠️ No schedule data available - showing empty state');
                schedulesByHourCtx.parentElement.innerHTML = '<div style="display:flex;align-items:center;justify-content:center;height:100%;color:#94a3b8;font-size:14px;flex-direction:column;"><div style="font-size:48px;margin-bottom:10px;">🕐</div><div>No schedules yet</div><div style="font-size:12px;color:#cbd5e1;margin-top:5px;">Schedule some shows to see data here</div></div>';
            }
        } catch(e) {
            console.error('❌ Schedules by hour chart error:', e);
            console.error('Error stack:', e.stack);
        }
    } else {
        console.error('❌ Schedules by hour chart canvas element not found!');
    }


    // Activity Type Chart
    var activityTypeCtx = document.getElementById('activityTypeChart');
    console.log('📊 Activity type chart canvas:', activityTypeCtx ? 'Found' : 'NOT FOUND');
    
    if (activityTypeCtx) {
        try {
            var activityLabels = <?php echo json_encode($activityByType->pluck('action')); ?>;
            var activityData = <?php echo json_encode($activityByType->pluck('count')); ?>;
            
            console.log('📊 Activity type chart data:', {
                labels: activityLabels,
                data: activityData,
                labelsCount: activityLabels.length,
                dataCount: activityData.length
            });
            
            if (activityLabels.length > 0 && activityData.length > 0) {
                window.activityTypeChart = new Chart(activityTypeCtx, {
                    type: 'doughnut',
                    data: {
                        labels: activityLabels,
                        datasets: [{
                            data: activityData,
                            backgroundColor: [
                                '#3b82f6', '#8b5cf6', '#10b981', 
                                '#f59e0b', '#ef4444', '#06b6d4',
                                '#ec4899', '#14b8a6', '#f97316'
                            ],
                            borderWidth: 3,
                            borderColor: '#fff',
                            hoverOffset: 8
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        cutout: '70%',
                        plugins: {
                            legend: {
                                position: 'bottom',
                                labels: {
                                    padding: 15,
                                    font: { size: 11 },
                                    color: '#64748b',
                                    usePointStyle: true,
                                    pointStyle: 'circle'
                                }
                            },
                            tooltip: {
                                backgroundColor: 'rgba(0, 0, 0, 0.8)',
                                padding: 12,
                                callbacks: {
                                    label: function(context) {
                                        return context.label + ': ' + context.parsed + ' activities';
                                    }
                                }
                            }
                        }
                    }
                });
                console.log('✅ Activity type chart created successfully!', window.activityTypeChart);
            } else {
                console.warn('⚠️ No activity type data available - showing empty state');
                activityTypeCtx.parentElement.innerHTML = '<div style="display:flex;align-items:center;justify-content:center;height:100%;color:#94a3b8;font-size:14px;flex-direction:column;"><div style="font-size:48px;margin-bottom:10px;">📋</div><div>No activity types yet</div><div style="font-size:12px;color:#cbd5e1;margin-top:5px;">Activity distribution will show here</div></div>';
            }
        } catch(e) {
            console.error('❌ Activity type chart error:', e);
            console.error('Error stack:', e.stack);
        }
    } else {
        console.error('❌ Activity type chart canvas element not found!');
    }
    
    console.log('✅ Charts initialization complete');
}

// NO AUTO-REFRESH - Charts stay visible permanently
// User can manually refresh page if they want updated data
console.log('📊 Analytics page loaded - charts will persist without auto-refresh');
</script>
<?php $__env->stopPush(); ?><?php /**PATH C:\projectwater\projectwater mqtt\resources\views\livewire\analytics.blade.php ENDPATH**/ ?>