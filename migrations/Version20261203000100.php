<?php
namespace DoctrineMigrations;
use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;
final class Version20261203000100 extends AbstractMigration
{
    public function up(Schema $schema): void
    {
        foreach (['category', 'status', 'assignee'] as $name) {
            $table = $schema->createTable($name);
            $table->addColumn('id', 'integer', ['autoincrement' => true]);
            $table->setPrimaryKey(['id']);
            $table->addColumn('name', 'string', ['length' => 100]);
            if ($name === 'status') {
                $table->addColumn('code', 'string', ['length' => 30, 'notnull' => false]);
            }
        }
        $user = $schema->createTable('app_user');
        $user->addColumn('id', 'integer', ['autoincrement' => true]);
        $user->setPrimaryKey(['id']);
        $user->addColumn('email', 'string', ['length' => 180]);
        $user->addUniqueIndex(['email']);
        $user->addColumn('roles', 'json');
        $user->addColumn('password', 'string');
        $ticket = $schema->createTable('ticket');
        $ticket->addColumn('id', 'integer', ['autoincrement' => true]);
        $ticket->setPrimaryKey(['id']);
        $ticket->addColumn('author', 'string', ['length' => 180]);
        $ticket->addColumn('description', 'string', ['length' => 250]);
        $ticket->addColumn('opened_at', 'datetime_immutable');
        $ticket->addColumn('closed_at', 'datetime_immutable', ['notnull' => false]);
        foreach (['category', 'status', 'assignee'] as $name) {
            $ticket->addColumn($name.'_id', 'integer', ['notnull' => $name !== 'assignee']);
            $ticket->addForeignKeyConstraint($name, [$name.'_id'], ['id']);
        }
    }
    public function down(Schema $schema): void
    {
        foreach (['ticket', 'app_user', 'assignee', 'status', 'category'] as $name) {
            $schema->dropTable($name);
        }
    }
}
